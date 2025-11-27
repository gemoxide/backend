<?php

namespace App\Libraries\Word;

use App\Models\Product;

class ProductListWord extends Word
{

    public function __construct(protected Product $product)
    {
        parent::__construct();
    }

    public function create(): static
    {
        $section = $this->document->addSection(['pageNumberingStart' => 1]);

        $footer = $section->addFooter();
        $footer->addPreserveText('{PAGE}', null, ['alignment' => 'right']);

        $section->addImage(public_path('assets/logo/cclpi_logo_orig.jpg'));
        $section->addTitle('Product Information');
        $section->addText('Product Name: ' . $this->product->name);
        $section->addText('Product Description: ' . $this->product->description);
        $section->addText('Product Created At: ' . $this->product->created_at);
        $section->addText('Product Updated At: ' . $this->product->updated_at);

        return $this;
    }
}
