<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

trait HandlesOrderingAndToggle
{
    /**
     * Swap an item up or down in the ordered list and normalize sort_order 1..N.
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function moveOrderedModel(string $modelClass, Model $target, string $direction, string $indexRoute): RedirectResponse
    {
        $items = $modelClass::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $currentIndex = $items->search(fn (Model $item) => $item->getKey() === $target->getKey());

        if ($currentIndex === false) {
            return redirect()->route($indexRoute)->with('error', 'Item could not be reordered.');
        }

        $swapIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;

        if ($swapIndex >= 0 && $swapIndex < $items->count()) {
            $swapItem = $items[$swapIndex];
            $items[$swapIndex] = $items[$currentIndex];
            $items[$currentIndex] = $swapItem;

            foreach ($items as $position => $item) {
                $item->update(['sort_order' => $position + 1]);
            }
        }

        return redirect()->route($indexRoute)->with('success', 'Display order updated.');
    }

    protected function toggleModelActive(Model $target, string $indexRoute): RedirectResponse
    {
        $target->update([
            'is_active' => ! (bool) $target->getAttribute('is_active'),
        ]);

        return redirect()->route($indexRoute)->with('success', 'Visibility status updated.');
    }
}
