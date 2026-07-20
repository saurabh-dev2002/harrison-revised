<?php

namespace App\Repositories\Back;

use App\{
    Models\Item,
    Models\Gallery,
    Helpers\ImageHelper
};
use App\Models\Currency;
use App\Models\ItemPrice;
use App\Models\ItemPriceVariation;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ItemRepository
{

    /**
     * Store item.
     *
     * @param  \App\Http\Requests\ItemRequest  $request
     * @return void
     */

    public function store($request)
    {
        // dd($request->prices);
        $input = $request->all();
        if ($file = $request->file('photo')) {
            $images_name = ImageHelper::ItemhandleUploadedImage($request->file('photo'), 'assets/images/harrison/items');

            $input['photo'] = 'harrison/items/' . $images_name[0];
            $input['thumbnail'] = 'harrison/items/' . $images_name[1];
        }

        $curr = Currency::where('is_default', 1)->first();
        $input['discount_price'] = $request->discount_price / $curr->value;
        $input['previous_price'] = $request->previous_price / $curr->value;

        if ($request->has('meta_keywords')) {
            $input['meta_keywords'] = str_replace(["value", "{", "}", "[", "]", ":", "\""], '', $request->meta_keywords);
        }

        if ($request->has('is_social')) {
            $input['social_icons'] = json_encode($input['social_icons']);
            $input['social_links'] = json_encode($input['social_links']);
        } else {
            $input['is_social']    = 0;
            $input['social_icons'] = null;
            $input['social_links'] = null;
        }

        if ($request->has('tags')) {
            $input['tags'] = str_replace(["value", "{", "}", "[", "]", ":", "\""], '', $request->tags);
        }

        if ($request->has('is_specification')) {
            $input['specification_name'] = json_encode($input['specification_name']);
            $input['specification_description'] = json_encode($input['specification_description']);
        } else {
            $input['is_specification']    = 0;
            $input['specification_name'] = null;
            $input['specification_description'] = null;
        }

        if ($request->has('license_name') && $request->has('license_key')) {
            $input['license_name'] = json_encode($input['license_name']);
            $input['license_key'] = json_encode($input['license_key']);
        } else {
            $input['license_name'] = null;
            $input['license_key'] = null;
        }

        $input['product_inquiry'] = $request->product_inquiry ?? 0;
        $input['disallow_add_to_cart'] = $request->disallow_add_to_cart ?? 0;

        // digital product file upload
        if ($request->item_type == 'digital') {
            if ($request->hasFile('file')) {
                $file = $request->file;
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $file->move('assets/files', $name);
                $input['file'] = $name;
            }
        }

        if ($request->item_type == 'license') {
            if ($request->hasFile('file')) {
                $file = $request->file;
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $file->move('assets/files', $name);
                $input['file'] = $name;
            }
        }


        $input['is_type'] = $input['type'] ?? null;

        $input['slug'] = ($input['slug']) ? Str::slug($input['slug']) : Str::slug($input['name']);

        $item = Item::create($input);
        $item_id = $item->id;

        if (isset($input['galleries'])) {
            $this->galleriesUpdate($request, $item_id);
        }

        foreach ($request->prices as $priceRow) {
            $itemPrice = ItemPrice::create([
                'item_id' => $item_id,
                'price' => $priceRow['price'] / $curr->value,
            ]);

            foreach ($priceRow['sub_variations'] as $variationId => $subVariationId) {
                // dd($variationId);
                ItemPriceVariation::insert([
                    'item_price_id' => $itemPrice->id,
                    'variation_id' => $variationId,
                    'sub_variation_id' => $subVariationId,
                    'created_at' => Carbon::now()
                ]);
            }
        }

        return $item_id;
    }

    /**
     * Update item.
     *
     * @param  \App\Http\Requests\ItemRequest  $request
     * @return void
     */

    public function update($item, $request)
    {
        $curr = Currency::where('is_default', 1)->first();
        $incomingPriceIds = [];
        // dd($request->prices);

        // Update variation prices
        $incomingPriceIds = [];
        $item->prices()->delete(); // Optional: clear old variation prices

        foreach ($request->prices as $priceData) {
            if (empty($priceData['price']) || empty($priceData['sub_variations'])) {
                continue;
            }

            // Create new price
            $price = $item->prices()->create([
                'price' => $priceData['price'] / $curr->value,
            ]);
            $incomingPriceIds[] = $price->id;

            // Add each sub_variation for this price
            foreach ($priceData['sub_variations'] as $variationId => $subVariationId) {
                $price->priceVariations()->create([
                    'variation_id' => $variationId,
                    'sub_variation_id' => $subVariationId,
                ]);
            }
        }

        // update variation price

        $input = $request->all();

        if ($request->file('photo')) {

            $images_name = ImageHelper::ItemhandleUpdatedUploadedImage($request->photo, '/assets/images/harrison/items', $item, '/assets/images/harrison/items/', 'photo');
            $input['photo'] = 'harrison/items/' . $images_name[0];
            $input['thumbnail'] = 'harrison/items/' . $images_name[1];
        }


        if ($request->has('meta_keywords')) {
            $input['meta_keywords'] = str_replace(["value", "{", "}", "[", "]", ":", "\""], '', $request->meta_keywords);
        }

        $curr = Currency::where('is_default', 1)->first();
        $input['discount_price'] = $request->discount_price / $curr->value;
        $input['previous_price'] = $request->previous_price / $curr->value;


        if ($request->has('is_social')) {
            $input['social_icons'] = json_encode($input['social_icons']);
            $input['social_links'] = json_encode($input['social_links']);
        } else {
            $input['is_social']    = 0;
            $input['social_icons'] = null;
            $input['social_links'] = null;
        }

        if ($request->has('tags')) {
            $input['tags'] = str_replace(["value", "{", "}", "[", "]", ":", "\""], '', $request->tags);
        }

        if ($request->has('is_specification')) {
            $input['specification_name'] = json_encode($input['specification_name']);
            $input['specification_description'] = json_encode($input['specification_description']);
        } else {
            $input['is_specification']    = 0;
            $input['specification_name'] = null;
            $input['specification_description'] = null;
        }

        if ($request->has('license_name') && $request->has('license_key')) {
            $input['license_name'] = json_encode($input['license_name']);
            $input['license_key'] = json_encode($input['license_key']);
        } else {
            $input['license_name'] = null;
            $input['license_key'] = null;
        }

        $input['product_inquiry'] = $request->product_inquiry ?? 0;
        $input['disallow_add_to_cart'] = $request->disallow_add_to_cart ?? 0;


        if ($request->item_type == 'digital') {
            if (!$request->hasFile('file')) {
                if ($request->link) {
                    if (file_exists('assets/files/' . $item->file)) {
                        unlink('assets/files/' . $item->file);
                    }
                    $input['file'] = null;
                }
            }
        }
        // digital product file upload
        if ($request->item_type == 'digital') {
            if ($request->hasFile('file')) {
                if ($item->file) {
                    if (file_exists('assets/files/' . $item->file)) {
                        unlink('assets/files/' . $item->file);
                    }
                }

                $file = $request->file;
                $name = time() . str_replace(' ', '', $file->getClientOriginalName());
                $file->move('assets/files', $name);
                $input['file'] = $name;
                $input['link'] = null;
            }
        }
        $input['is_type'] = $input['type'] ?? null;

        $item->update($input);
        if (isset($input['galleries'])) {
            $this->galleriesUpdate($request, $item->id);
        }
    }

    public function highlight($item, $request)
    {
        $input = $request->all();
        if ($request->is_type != 'flash_deal') {
            $input['date'] = null;
        }
        $item->update($input);
    }

    /**
     * Delete item.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function delete($item)
    {
        if ($item->galleries()->count() > 0) {
            foreach ($item->galleries as $gallery) {
                $this->galleryDelete($gallery);
            }
        }

        if ($item->campaigns->count() > 0) {
            $item->campaigns()->delete();
        }
        if ($item->reviews->count() > 0) {
            $item->reviews()->delete();
        }

        if ($item->attributes()->count() > 0) {
            foreach ($item->attributes as $attribute) {
                $attribute->options()->delete();
            }
            $item->attributes()->delete();
        }

        ImageHelper::handleDeletedImage($item, 'photo', 'assets/images/');
        ImageHelper::handleDeletedImage($item, 'thumbnail', 'assets/images/');
        if ($item->item_type == 'digital' && $item->file) {
            ImageHelper::handleDeletedImage($item, 'file', 'assets/files/');
        }
        $item->delete();
    }

    /**
     * Update gallery.
     *
     * @param  \App\Http\Requests\GalleryRequest  $request
     * @return void
     */

    public function galleriesUpdate($request, $item_id = null)
    {
        Gallery::insert($this->storeImageData($request, $item_id));
    }

    /**
     * Delete gallery.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function galleryDelete($gallery)
    {
        ImageHelper::handleDeletedImage($gallery, 'photo', '/assets/images');
        $gallery->delete();
    }

    /**
     * Custom Function.
     * @return void
     */

    public function storeImageData($request, $item_id = null)
    {
        $storeData = [];
        if ($galleries = $request->file('galleries')) {
            foreach ($galleries as $key => $gallery) {
                $storeData[$key] = [
                    'photo' =>  'harrison/items/' . ImageHelper::handleUploadedImage($gallery, 'assets/images/harrison/items'),
                    'item_id' => $item_id ? $item_id : $request['item_id'],
                ];
            }
        }
        return $storeData;
    }
}
