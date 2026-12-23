<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeoHealthController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('seo.manage'), 403);

        $published = PostTranslation::query()->where('status', 'published')->with('post');

        $missingSeoTitle = (clone $published)->where(fn ($q) => $q->whereNull('seo_title')->orWhere('seo_title', ''))->get();
        $missingSeoDesc = (clone $published)->where(fn ($q) => $q->whereNull('seo_description')->orWhere('seo_description', ''))->get();
        $missingAlt = (clone $published)->where(fn ($q) => $q->whereNull('featured_image_alt')->orWhere('featured_image_alt', ''))->get();
        $noindexItems = PostTranslation::query()->where('no_index', true)->with('post')->get();
        $missingImagePosts = Post::query()->whereNull('featured_media_id')->with('translations')->get();
        $orphanPosts = Post::query()->whereNull('category_id')->with('translations')->get();

        $duplicateSlugs = DB::table('post_translations')
            ->select('locale', 'slug', DB::raw('COUNT(*) as total'))
            ->groupBy('locale', 'slug')
            ->having('total', '>', 1)
            ->get();

        return view('admin.seo.health', [
            'summary' => [
                'published' => (clone $published)->count(),
                'indexable' => (clone $published)->where('no_index', false)->count(),
                'noindex' => $noindexItems->count(),
                'missing_title' => $missingSeoTitle->count(),
                'missing_desc' => $missingSeoDesc->count(),
                'missing_alt' => $missingAlt->count(),
                'missing_img' => $missingImagePosts->count(),
                'orphans' => $orphanPosts->count(),
                'dup_slugs' => $duplicateSlugs->count(),
            ],
            'missingSeoTitle' => $missingSeoTitle,
            'missingSeoDesc' => $missingSeoDesc,
            'missingAlt' => $missingAlt,
            'noindexItems' => $noindexItems,
            'missingImagePosts' => $missingImagePosts,
            'orphanPosts' => $orphanPosts,
            'duplicateSlugs' => $duplicateSlugs,
        ]);
    }
}
