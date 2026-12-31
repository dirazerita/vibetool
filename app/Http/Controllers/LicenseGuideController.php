<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;

/**
 * Panduan memberi lisensi ke produk (admin dan member penjual), plus dokumen teknisnya untuk developer.
 */
class LicenseGuideController extends Controller
{
    public function admin(Request $request): View
    {
        return $this->guide($request, 'admin.licenses.guide', Product::query());
    }

    public function member(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->canUploadProduct(), 403, 'Anda tidak memiliki izin untuk mengupload produk.');

        return $this->guide($request, 'dashboard.license-guide', Product::where('created_by', $user->id));
    }

    /** docs/SOFTWARE_INTEGRATION.md sebagai halaman web. */
    public function docs(): View
    {
        $html = Str::markdown(file_get_contents(base_path('docs/SOFTWARE_INTEGRATION.md')), [
            'heading_permalink' => ['id_prefix' => '', 'fragment_prefix' => '', 'apply_id_to_heading' => true, 'insert' => 'none'],
        ], [new HeadingPermalinkExtension]);

        return view('docs.license', ['html' => $html]);
    }

    private function guide(Request $request, string $view, Builder $products): View
    {
        $products = $products->where('product_type', 'software')->orderBy('title')->get(['title', 'slug'])->map->only(['title', 'slug'])->values();

        return view($view, [
            'products' => $products,
            'selected' => $products->firstWhere('slug', $request->query('produk')) ?? $products->first(),
        ]);
    }
}
