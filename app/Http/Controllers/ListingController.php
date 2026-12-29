<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function index()
    {
        return $this->browse('Latest listings', Listing::query());
    }

    public function byCategory(Category $category)
    {
        return $this->browse($category->name, $this->inCategory(Listing::query(), $category));
    }

    public function byCity(string $city)
    {
        return $this->browse("Listings in $city", Listing::where('city', $city));
    }

    public function byCityCategory(string $city, Category $category)
    {
        $query = $this->inCategory(Listing::where('city', $city), $category);

        return $this->browse("{$category->name} in $city", $query);
    }

    // Filter form on the home page redirects to the clean URL
    public function filter(Request $request)
    {
        $city = trim((string) $request->query('city'));
        $category = $request->query('category');

        if ($city && $category) {
            return redirect()->route('city.category', [$city, $category]);
        }
        if ($city) {
            return redirect()->route('city', $city);
        }
        if ($category) {
            return redirect()->route('category', $category);
        }

        return redirect()->route('home');
    }

    public function mine(Request $request)
    {
        return $this->browse('My listings', Listing::where('user_id', $request->user()->id));
    }

    public function show(Listing $listing)
    {
        return view('listings.show', compact('listing'));
    }

    public function create()
    {
        return $this->form(new Listing);
    }

    public function store(Request $request)
    {
        $listing = new Listing($this->validated($request));
        $listing->user_id = $request->user()->id;
        $listing->save();

        return redirect()->route('listings.show', $listing)->with('status', 'Listing published.');
    }

    public function edit(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);

        return $this->form($listing);
    }

    public function update(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        $listing->update($this->validated($request));

        return redirect()->route('listings.show', $listing)->with('status', 'Listing updated.');
    }

    public function destroy(Request $request, Listing $listing)
    {
        abort_unless($listing->user_id === $request->user()->id, 403);
        $listing->delete();

        return redirect()->route('listings.mine')->with('status', 'Listing deleted.');
    }

    private function browse(string $title, $query)
    {
        return view('listings.index', [
            'title' => $title,
            'listings' => $query->with('category')->latest()->paginate(12),
            'categories' => $this->categories(),
            'cities' => Listing::select('city')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    private function inCategory($query, Category $category)
    {
        $ids = $category->children()->pluck('id')->push($category->id);

        return $query->whereIn('category_id', $ids);
    }

    private function categories()
    {
        return Category::whereNull('parent_id')->with('children')->orderBy('name')->get();
    }

    private function form(Listing $listing)
    {
        return view('listings.form', ['listing' => $listing, 'categories' => $this->categories()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:product,service',
            'name' => 'required|string|max:150',
            'description' => 'required|string|max:3000',
            'category_id' => ['required', Rule::exists('categories', 'id')->whereNotNull('parent_id')],
            'country' => 'required|string|max:80',
            'state' => 'required|string|max:80',
            'city' => 'required|string|max:80|not_regex:#[/\\\\]#',
            'area' => 'required|string|max:120',
            'price' => 'required|numeric|min:0|max:9999999999',
        ]);
    }
}
