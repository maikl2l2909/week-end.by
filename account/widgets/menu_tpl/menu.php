<a href="<?= \yii\helpers\Url::to(['my-ads/create', 'category_id' => $category['id']]) ?>" <?php if(isset($category['children'])) echo 'data-toggle="modal" data-target="#' . $category['name_eng'] . '"';?>>
    <div class="category">
        <i class="<?= isset($this->categoryIcons[$category['name_eng']]) ? $this->categoryIcons[$category['name_eng']] : 'fa fa-sticky-note'; ?>"></i>
        <span><?= $category['name']; ?></span>
    </div>
</a>
<?php if(isset($category['children'])): ?>
    <div class="modal fade" id="<?=$category['name_eng'];?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><b>Выберите категорию</b></h5>
                </div>
                <div class="modal-body">
                    <?= $this->getMenuHtml($category['children']) ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>