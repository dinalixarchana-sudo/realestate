<?php
namespace App\Http\Controllers;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::with('user')->latest()->paginate(12);
        return view('properties.index', compact('properties'));
    }
    public function mine(Request $request): View
    {
        $properties = $request->user()->properties()->with('user')->latest()->paginate(12);
        return view('properties.index', compact('properties'));
    }
    public function create(): View { return view('properties.form', ['property' => new Property()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['property_image'] = $request->file('property_image')->store('properties', 'public');
        $request->user()->properties()->create($data);
        return redirect()->route('properties.mine')->with('success', 'Property listing published.');
    }
    public function edit(Request $request, Property $property): View
    {
        $property = $request->user()->properties()->findOrFail($property->id);
        return view('properties.form', compact('property'));
    }
    public function update(Request $request, Property $property): RedirectResponse
    {
        $property = $request->user()->properties()->findOrFail($property->id);
        $data = $request->validate($this->rules(false));
        if ($request->hasFile('property_image')) {
            if ($property->property_image) Storage::disk('public')->delete($property->property_image);
            $data['property_image'] = $request->file('property_image')->store('properties', 'public');
        }
        $property->update($data);
        return redirect()->route('properties.mine')->with('success', 'Property listing updated.');
    }
    public function destroy(Request $request, Property $property): RedirectResponse
    {
        $property = $request->user()->properties()->findOrFail($property->id);
        if ($property->property_image) Storage::disk('public')->delete($property->property_image);
        $property->delete();
        return redirect()->route('properties.mine')->with('success', 'Property listing deleted.');
    }
    private function rules(bool $imageRequired = true): array
    {
        return ['title' => ['required','string','max:255'], 'property_image' => [$imageRequired ? 'required' : 'nullable','image','mimes:jpg,jpeg,png,webp','max:5120'], 'description' => ['required','string','max:10000'], 'location' => ['required','string','max:255'], 'price' => ['required','numeric','min:0','max:999999999.99'], 'contact_number' => ['required','string','max:30']];
    }
}
