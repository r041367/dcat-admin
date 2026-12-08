<?php

namespace Dcat\Admin\Grid\Filter;

use Illuminate\Support\Arr;

class StartWith extends AbstractFilter
{
    protected $type = 'like';

    /**
     * Get condition of this filter.
     *
     * @param  array  $inputs
     * @return array|mixed|void
     */
    public function condition($inputs)
    {
        $value = Arr::get($inputs, $this->column);

        // Ignore arrays (e.g. a tampered `column[]=x` query string) instead of failing with "Array to string conversion".
        if ($value === null || ! is_scalar($value)) {
            return;
        }

        $this->value = $value;

        return $this->buildCondition($this->column, $this->type, "{$this->value}%");
    }

    public function ilike()
    {
        $this->type = 'ilike';

        return $this;
    }
}
