<?php
$this->title = 'Отчёт «Конверсии»';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="CityReportConversions">
    <!-- /Search -->
    <?php echo $this->render('_search', [
        'searchForm' => $searchForm,
    ]); ?>
    <!-- ./Search -->
    
    <!-- /Table -->
    <table class="table table-striped table-bordered table-condensed">
        <thead>
            <tr>
                <th>&nbsp;</th>
                <?php foreach($cities as $id => $name): ?>
                    <th class="text-right"><?= $name ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($dataset as $data): ?>
                <tr>
                    <th>
                        <?= (new \backend\helpers\CityReportHelper)->formatDateOrPeriod($searchForm, $data) ?>
                    </th>
                    <?php foreach($data['conversions'] as $conversion): ?>
                    <td class="text-right"><?= \Yii::$app->formatter->asPercent($conversion, 1) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- ./Table -->
</div>
