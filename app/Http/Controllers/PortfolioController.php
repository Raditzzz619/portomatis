<?php

namespace App\Http\Controllers;

use App\Models\BuilderPortfolio;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    /**
     * Menampilkan semua portfolio.
     */
    public function index()
    {
        // Paginate IDs first so large photos in builder content never enter the sort.
        $entries = Portfolio::query()->select(['id', 'updated_at'])->selectRaw("'legacy' as source")
            ->unionAll(BuilderPortfolio::query()->select(['id', 'updated_at'])->selectRaw("'builder' as source"));
        $portfolios = DB::query()->fromSub($entries, 'portfolio_entries')
            ->orderByDesc('updated_at')->orderByDesc('id')->orderBy('source')
            ->paginate(12)->withQueryString();
        $page = $portfolios->getCollection();
        $legacy = Portfolio::whereIn('id', $page->where('source', 'legacy')->pluck('id'))->get()->keyBy('id');
        $builder = BuilderPortfolio::with('user:id,name,email,role')
            ->whereIn('id', $page->where('source', 'builder')->pluck('id'))
            ->get(['id', 'user_id', 'content->personal->name as name', 'content->personal->role as profession',
                'content->personal->email as portfolio_email', 'content->personal->bio as description',
                'content->template as template', 'completed_at', 'published_token', 'created_at', 'updated_at'])
            ->keyBy('id');
        $portfolios->setCollection($page->map(fn ($entry) => $entry->source === 'builder'
            ? $builder->get($entry->id) : $legacy->get($entry->id))->filter()->values());

        return response()->view('portfolios.index', compact('portfolios'))
            ->header('Cache-Control', 'private, no-store');
    }

    /**
     * Menampilkan form tambah portfolio.
     */
    public function create()
    {
        return redirect()->route('builder.step', 'template');
    }

    /**
     * Menyimpan portfolio baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Portfolio::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail portfolio.
     */
    public function show(string $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        return view('portfolios.show', compact('portfolio'));
    }

    /**
     * Menampilkan form edit portfolio.
     */
    public function edit(string $id)
    {
        $portfolio = Portfolio::findOrFail($id);

        return view('portfolios.edit', compact('portfolio'));
    }

    /**
     * Memperbarui portfolio.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $portfolio = Portfolio::findOrFail($id);

        $portfolio->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio berhasil diperbarui.');
    }

    /**
     * Menghapus portfolio.
     */
    public function destroy(string $id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->delete();

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio berhasil dihapus.');
    }
}
