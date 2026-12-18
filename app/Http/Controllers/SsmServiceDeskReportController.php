<?php

namespace App\Http\Controllers;

use App\Exports\SsmDeskReportExport;
use App\Models\SsmServiceDesk\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * SSM Service Desk, Report Builder tab (resources/views/ssm-service-desk/index.blade.php, "REPORT BUILDER").
 * Each officer's saved reports (only their own), and the Excel download. Routes: routes/web.php, "SSM Service Desk API".
 *
 * The charts are worked out in the page from the tickets it already has, so a saved report keeps only its settings
 * (period and items) and shows up-to-date numbers whenever it is opened. The PDF is the browser's own "Save as PDF"
 * of the A4 pages, so it looks exactly like the screen.
 */
class SsmServiceDeskReportController extends Controller
{
    private const MAX_REPORTS = 50;
    private const MAX_ITEMS = 40;

    public function __construct()
    {
        // "View as" (Super Admin): while the page is shown as someone else it sends X-SSM-View-As, and nothing is
        // saved. The Excel download is a POST but changes nothing, so it is allowed.
        $this->middleware(function ($request, $next) {
            abort_if($request->hasHeader('X-SSM-View-As') && !$request->isMethodSafe(), 403,
                'You are viewing the page as someone else, so nothing is saved.');

            return $next($request);
        })->except('excel');
    }

    /** My saved reports, newest change first. */
    public function index()
    {
        return response()->json([
            'reports' => Report::query()->where('user_id', Auth::id())->orderByDesc('updated_at')->get()
                ->map(function (Report $r) { return $this->present($r); })->values(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (Report::query()->where('user_id', Auth::id())->count() >= self::MAX_REPORTS) {
            return response()->json(['message' => 'You can keep up to '.self::MAX_REPORTS.' saved reports. Delete one first.'], 422);
        }
        $report = Report::query()->create(['user_id' => Auth::id()] + $data);

        return response()->json($this->present($report), 201);
    }

    public function update(Request $request, Report $report)
    {
        $this->own($report);
        $report->update($this->validated($request));

        return response()->json($this->present($report));
    }

    public function destroy(Report $report)
    {
        $this->own($report);
        $report->delete();

        return response()->json(['deleted' => true]);
    }

    /**
     * The report as .xlsx. The page sends the tables it shows: sheets[] = {title, rows[][]}; cells are text or numbers.
     */
    public function excel(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sheets' => ['required', 'array', 'min:1', 'max:'.(self::MAX_ITEMS + 2)],
            'sheets.*.title' => ['required', 'string', 'max:100'],
            'sheets.*.rows' => ['present', 'array', 'max:20000'],
            'sheets.*.rows.*' => ['array', 'max:40'],
        ]);

        $sheets = array_map(function ($sheet) {
            return [
                'title' => $sheet['title'],
                'rows' => array_map(function ($row) {
                    return array_map(function ($cell) { return $this->cell($cell); }, array_values((array) $row));
                }, $sheet['rows']),
            ];
        }, $request->input('sheets'));

        $name = $request->input('name');
        array_unshift($sheets, ['title' => 'Report', 'rows' => [
            ['Tiket Aduan SSM · SSM Helpdesk report'],
            ['Report', $this->cell($name)],
            ['Period', $this->cell((string) $request->input('period', ''))],
            ['Prepared by', $this->cell((string) optional(Auth::user())->name)],
            ['Downloaded', now()->format('j M Y, H:i')],
        ]]);

        return Excel::download(new SsmDeskReportExport($sheets), (Str::slug($name) ?: 'ssm-report').'.xlsx');
    }

    /* ------------------------------------------------------------------ helpers */

    private function validated(Request $request): array
    {
        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'definition' => ['required', 'array'],
            'definition.period' => ['required', 'array'],
            'definition.period.per' => ['required', 'string', 'in:month,last-month,3m,year,12m,custom'],
            'definition.period.from' => ['nullable', 'date_format:Y-m-d'],
            'definition.period.to' => ['nullable', 'date_format:Y-m-d'],
            'definition.items' => ['present', 'array', 'max:'.self::MAX_ITEMS],
            'definition.items.*.kind' => ['required', 'in:chart,figs,text,break'],
            'definition.items.*.text' => ['nullable', 'string', 'max:4000'],
            'definition.items.*.title' => ['nullable', 'string', 'max:150'],
            'definition.items.*.note' => ['nullable', 'string', 'max:4000'],
            'definition.page' => ['nullable', 'array'],
            'definition.page.sub' => ['nullable', 'string', 'max:150'],
            'definition.page.by' => ['nullable', 'string', 'max:150'],
            'definition.page.orient' => ['nullable', 'in:portrait,landscape'],
        ]);

        // Keep only the settings the page uses, so nothing else can be stored through this
        $keys = ['kind', 'title', 'text', 'note', 'ctype', 'm', 'by', 'split', 'fStatus', 'fType', 'fOff', 'sort', 'top', 'values'];
        $items = array_map(function ($item) use ($keys) {
            $item = array_intersect_key((array) $item, array_flip($keys));
            return array_map(function ($v) { return is_bool($v) ? $v : Str::limit((string) $v, 4000, ''); }, $item);
        }, $request->input('definition.items', []));

        return [
            'name' => $request->input('name'),
            'definition' => [
                'period' => array_intersect_key($request->input('definition.period'), array_flip(['per', 'from', 'to'])),
                // Subtitle, "Prepared by" and page orientation (Report details)
                'page' => array_intersect_key((array) $request->input('definition.page', []), array_flip(['sub', 'by', 'orient'])),
                'items' => array_values($items),
            ],
        ];
    }

    private function own(Report $report): void
    {
        abort_unless((int) $report->user_id === (int) Auth::id(), 404);
    }

    private function present(Report $r): array
    {
        return ['id' => $r->id, 'name' => $r->name, 'definition' => $r->definition, 'updated_at' => optional($r->updated_at)->toIso8601String()];
    }

    // Numbers stay numbers. Text that Excel would read as a formula (= + - @ at the start) gets a leading apostrophe.
    private function cell($v)
    {
        if (is_int($v) || is_float($v) || $v === null) {
            return $v;
        }
        $v = Str::limit((string) $v, 1000, '');

        return preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;
    }
}
