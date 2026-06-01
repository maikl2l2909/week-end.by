<?php
/**
 * @var $this yii\web\View
 */
use backend\assets\BackendAsset;
use backend\widgets\Menu;
use common\models\TimelineEvent;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\ArrayHelper;
use yii\bootstrap4\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;

$bundle = BackendAsset::register($this);
?>
<?php $this->beginContent('@backend/views/layouts/base.php'); ?>
    <div class="wrapper">
        <!-- header logo: style can be found in header.less -->
        <header class="main-header">
            <a href="<?php echo Yii::getAlias('@frontendUrl') ?>" class="logo">
                <!-- Add the class icon to your logo image or logo icon to add the margining -->
                <?php echo Yii::$app->name ?>
            </a>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top" role="navigation">
                <!-- Sidebar toggle button-->
                <style>
                    .main-header .sidebar-toggle:before {
                        content: "";
                    }
                </style>
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only"><?php echo Yii::t('backend', 'Toggle navigation') ?></span>
                    <?php echo FAS::icon('bars') ?>
                </a>
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <li id="timeline-notifications" class="notifications-menu">
                            <a href="<?php echo Url::to(['/timeline-event/index']) ?>">
                                <i class="fa fa-bell"></i>
                                <span class="label label-success">
                                    <?php echo TimelineEvent::find()->today()->count() ?>
                                </span>
                            </a>
                        </li>
                        <!-- Notifications: style can be found in dropdown.less -->
                        <li id="log-dropdown" class="dropdown notifications-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-warning"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="footer">
                                    <?php echo Html::a(Yii::t('backend', 'View all'), ['/log/index']) ?>
                                </li>
                            </ul>
                        </li>
                        <!-- User Account: style can be found in dropdown.less -->
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>" class="user-image">
                                <span><?php echo Yii::$app->user->identity->username ?> <i class="caret"></i></span>
                            </a>
                            <ul class="dropdown-menu">
                                <!-- User image -->
                                <li class="user-header light-blue">
                                    <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>" class="img-circle" alt="User Image" />
                                    <p>
                                        <?php echo Yii::$app->user->identity->username ?>
                                        <small>
                                            <?php echo Yii::t('backend', 'Member since {0, date, short}', Yii::$app->user->identity->created_at) ?>
                                        </small>
                                </li>
                                <!-- Menu Footer-->
                                <li class="user-footer">
                                    <div class="pull-left">
                                        <?php echo Html::a(Yii::t('backend', 'Profile'), ['/sign-in/profile'], ['class'=>'btn btn-default btn-flat']) ?>
                                    </div>
                                    <div class="pull-left">
                                        <?php echo Html::a(Yii::t('backend', 'Account'), ['/sign-in/account'], ['class'=>'btn btn-default btn-flat']) ?>
                                    </div>
                                    <div class="pull-right">
                                        <?php echo Html::a(Yii::t('backend', 'Logout'), ['/sign-in/logout'], ['class'=>'btn btn-default btn-flat', 'data-method' => 'post']) ?>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <?php echo Html::a('<i class="fa fa-cogs"></i>', ['/site/settings'])?>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="<?php echo Yii::$app->user->identity->userProfile->getAvatar($this->assetManager->getAssetUrl($bundle, 'img/anonymous.jpg')) ?>" class="img-circle" />
                    </div>
                    <div class="pull-left info">
                        <p><?php echo Yii::t('backend', 'Hello, {username}', ['username'=>Yii::$app->user->identity->getPublicIdentity()]) ?></p>
                        <a href="<?php echo Url::to(['/sign-in/profile']) ?>">
                            <i class="fa fa-circle text-success"></i>
                            <?php echo Yii::$app->formatter->asDatetime(time()) ?>
                        </a>
                    </div>
                </div>
                <!-- sidebar menu: : style can be found in sidebar.less -->
                <?php echo Menu::widget([
                    'options'=>['class'=>'sidebar-menu', 'data-widget' => "tree"],
                    'linkTemplate' => '<a href="{url}">{icon}<span>{label}</span>{right-icon}{badge}</a>',
                    'submenuTemplate'=>"\n<ul class=\"treeview-menu\">\n{items}\n</ul>\n",
                    'activateParents'=>true,
                    'items'=>[
                        [
                            'label'=>Yii::t('backend', 'Main'),
                            'options' => ['class' => 'header']
                        ],
                        [
                            'label'=>Yii::t('backend', 'Timeline'),
                            'icon' => FAS::icon('stream', ['class' => ['nav-icon fa']]),
                            'url'=>['/timeline-event/index'],
                            'badge'=> TimelineEvent::find()->today()->count(),
                            'badgeBgClass'=>'label-success',
                            'visible' => Yii::$app->user->can('manager')
                        ],
                        [
                            'label' => Yii::t('backend', 'Ads'),
                            'icon' => FAS::icon('file', ['class' => ['nav-icon fa']]),
                            'url'=>['/ad/index'],

                        ],
                        [
                            'label'=>Yii::t('backend', 'Content'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                

                                ['label'=>Yii::t('backend', 'Static pages'), 'url'=>['/page/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Articles'), 'url'=>['/article/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Article Categories'), 'url'=>['/article-category/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Text Widgets'), 'url'=>['/widget-text/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Menu Widgets'), 'url'=>['/widget-menu/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Carousel Widgets'), 'url'=>['/widget-carousel/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Amenities'), 'url'=>['/amenity/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        
                        [ // Гео
                            'label'=>Yii::t('backend', 'Geo'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Cities'), 'url'=>['/city/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'City Districts'), 'url'=>['/city-district/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Neighbourhoods'), 'url'=>['/neighbourhood/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Metro Stations'), 'url'=>['/metro-station/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Zoom'), 'url'=>['/zoom/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label' => 'Улицы', 'url' => ['/street/index'], 'icon' => '<i class="fa fa-angle-double-right"></i>']
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Positions'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Positions List'), 'url'=>['/business-position/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'City Positions'), 'url'=>['/city-position/country'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Properties'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Properties'), 'url'=>['/property/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Metric'), 'url'=>['/property/metric'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>'Отчёт «Конверсии»', 'url'=>['/city-report/conversions'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label' => 'Метрика кликов по номеру', 'url' => ['/metric-phone-click/index'], 'icon' => '<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Hotels'),
                            'url' => '#',
                            'icon' => '<i class="fa fa-edit"></i>',
                            'options' => ['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items' => [
                                [
                                    'label'=>Yii::t('backend', 'Hotels'),
                                    'url'=>['/hotel/index'],
                                    'icon'=>'<i class="fa fa-angle-double-right"></i>'
                                ],
                            ]
                        ],
                        [
                            'label' => Yii::t('backend', 'Long Term Rentals'),
                            'url' => '#',
                            'icon' => '<i class="fa fa-edit"></i>',
                            'options' => ['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Long Term Rentals'),
                                    'url' => ['/long-term-rental/index'],
                                    'icon' => '<i class="fa fa-angle-double-right"></i>'
                                ],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Cafes and Restaurants'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Cafes and Restaurants'), 'url'=>['/place/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Cuisine'), 'url'=>['/cuisine/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Menu'), 'url'=>['/menu/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Menu Sections'), 'url'=>['/menu-section/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Menu Items'), 'url'=>['/menu-item/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Menu Portions'), 'url'=>['/menu-portion/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Table Reservation'), 'url'=>['/table-reservation/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Discout Statistics'), 'url'=>['/discout-statistic/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Metric'), 'url'=>['/place/metric'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Stomatology'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Stomatology'), 'url'=>['/stomatology/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Metric'), 'url'=>['/stomatology/metric'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        [
                            'label'=>Yii::t('common', 'Vacation Homes'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Homestead'), 'url'=>['/homestead/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'Promotions'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            // 'visible'=>Yii::$app->user->can('administrator'),
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                ['label'=>Yii::t('backend', 'Promotions'), 'icon'=>'<i class="fa fa-angle-double-right"></i>', 'url'=>['/business-promo/index']],
                            ]
                        ],
                        [
                            'label' => 'Периоды',
                            'icon' => '<i class="fa fa-angle-double-right"></i>',
                            'url'=>['/period/index'],
                            'visible' => Yii::$app->user->can('manager')
                        ],
                        [
                            'label' => 'Счета',
                            'icon' => '<i class="fa fa-angle-double-right"></i>',
                            'url' => '#',
                            'options' =>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Счета'),
                                    'url'   => ['/invoice/index'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                                [
                                    'label' => Yii::t('backend', 'Заканчивающиеся периоды'),
                                    'url'   => ['/invoice/ending-periods'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                                [
                                    'label' => "Оплаченные счета",
                                    'url'   => ['/invoice/paid-invoices'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                            ]
                        ],
                        [
                            'label' => 'Отчёты',
                            'url' => '#',
                            'icon' => '<i class="fa fa-angle-double-right"></i>',
                            'options' => ['class' => 'treeview'],
                            'visible' => Yii::$app->user->can('administrator'),
                            'items' => [
                                [
                                    'label' => 'Статистика рекламы',
                                    'url' => ['/report/advertising-statistics'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                                [
                                    'label' => 'Целевые визиты',
                                    'url' => ['statistics-city-category/index'],
                                    'icon' => '<i class="fa fa-edit"></i>',
                                    'visible' => Yii::$app->user->can('manager'),
                                ],
                            ]
                        ],
                        [
                            'label'=>Yii::t('backend', 'System'),
                            'options' => ['class' => 'header'],
                            'visible' => Yii::$app->user->can('manager'),
                        ],
                        [
                            'label'=>Yii::t('backend', 'Users'),
                            'icon'=>'<i class="fa fa-users"></i>',
                            'url'=>['/user/index'],
                            'visible'=>Yii::$app->user->can('manager')
                        ],
                        [
                            'label'=>Yii::t('backend', 'Clients'),
                            'url'=>['/client/index'],
                            'icon'=>'<i class="fa fa-users"></i>',
                            'visible' => Yii::$app->user->can('manager'),
                        ],
                        [
                            'label'=> 'Телефоны клиентов',
                            'url'=>['#'],
                            'icon'=>'<i class="fa fa-edit"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items' => [
                                [
                                    'label' => 'Телефоны клиентов',
                                    'url'   => ['/client-phone/index'],
                                    'icon'  => '<i class="fa fa-phone"></i>'
                                ],
                                [
                                    'label' => 'Роли телефонов клиетов',
                                    'url'   => ['/client-phone-role/index'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                            ]
                        ],
                        [
                            'label' => 'Рекламные компании',
                            'url' => '#',
                            'icon' => '<i class="fa fa-flag"></i>',
                            'options' => ['class' => 'treeview active'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items' => [
                                [
                                    'label' => Yii::t('backend', 'Google AdWords'),
                                    'url' => ['/google-adwords-campaigns/index'],
                                    'icon' => '<i class="fa fa-angle-double-right"></i>',
                                ],
                                [
                                    'label' => Yii::t('backend', 'Yandex Direct'),
                                    'url' => ['/yandex-direct-campaigns/index'],
                                    'icon' => '<i class="fa fa-angle-double-right"></i>',
                                ],
                            ],
                        ],
                        [
                            'label' => 'Курсы валют на сегодня',
                            'url' => ['/exchange-rates-daily/index'],
                            'icon' => '<i class="fa fa-edit"></i>',
                            'visible'=>Yii::$app->user->can('manager')
                        ],
                        [ // Масштабы карт
                            'label'   => Yii::t('backend', 'Scale Maps'),
                            'url'     => ['/scale-map/index'],
                            'icon'    => '<i class="fa fa-map"></i>',
                            'visible' => Yii::$app->user->can('administrator'),
                        ],
                        [ // Фильтр ссылок
                            'label'   => 'SEO',
                            'url'     => '#',
                            'icon'    => '<i class="fa fa-edit"></i>',
                            'options' => ['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('seo') || Yii::$app->user->can('manager'),
                            'items' => [
                                [ // Группы
                                    'label' => Yii::t('backend', 'Filter Links Groups'),
                                    'url'   => ['/filter-group/index'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                                [ // Ссылки
                                    'label' => Yii::t('backend', 'Filter Links Links'),
                                    'url'   => ['/filter-links/index'],
                                    'icon'  => '<i class="fa fa-angle-double-right"></i>'
                                ],
                                [
                                    'label'=>Yii::t('backend', 'SEO-tools'),
                                    'url'=>['/seotools/manage'],
                                    'icon'=>'<i class="fa fa-angle-double-right"></i>',
                                    'visible' => Yii::$app->user->can('seo') || Yii::$app->user->can('administrator'),
                                ],
                            ]
                        ],
                        
                        [
                            'label'=>Yii::t('backend', 'Other'),
                            'url' => '#',
                            'icon'=>'<i class="fa fa-cogs"></i>',
                            'options'=>['class'=>'treeview'],
                            'visible' => Yii::$app->user->can('manager'),
                            'items'=>[
                                [
                                    'label'=>Yii::t('backend', 'i18n'),
                                    'url' => '#',
                                    'icon'=>'<i class="fa fa-flag"></i>',
                                    'options'=>['class'=>'treeview'],
                                    'items'=>[
                                        ['label'=>Yii::t('backend', 'i18n Source Message'), 'url'=>['/i18n/i18n-source-message/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                        ['label'=>Yii::t('backend', 'i18n Message'), 'url'=>['/i18n/i18n-message/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                    ]
                                ],
                                ['label'=>Yii::t('backend', 'Key-Value Storage'), 'url'=>['/key-storage/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'File Storage'), 'url'=>['/file-storage/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'Cache'), 'url'=>['/cache/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                ['label'=>Yii::t('backend', 'File Manager'), 'url'=>['/file-manager/index'], 'icon'=>'<i class="fa fa-angle-double-right"></i>'],
                                [
                                    'label'=>Yii::t('backend', 'System Information'),
                                    'url'=>['/system-information/index'],
                                    'icon'=>'<i class="fa fa-angle-double-right"></i>'
                                ],
                                [
                                    'label'=>Yii::t('backend', 'Logs'),
                                    'url'=>['/log/index'],
                                    'icon'=>'<i class="fa fa-angle-double-right"></i>',
                                    'badge'=>\backend\models\SystemLog::find()->count(),
                                    'badgeBgClass'=>'label-danger',
                                ],
                            ]
                        ]
                    ]
                ]) ?>
            </section>
            <!-- /.sidebar -->
        </aside>

        <!-- Right side column. Contains the navbar and content of the page -->
        <aside class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    <?php echo $this->title ?>
                    <?php if (isset($this->params['subtitle'])): ?>
                        <small><?php echo $this->params['subtitle'] ?></small>
                    <?php endif; ?>
                </h1>

                <?php echo Breadcrumbs::widget([
                    'tag'=>'ol',
                    'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                ]) ?>
            </section>

            <!-- Main content -->
            <section class="content">
                <?php if (Yii::$app->session->hasFlash('alert')):?>
                    <?php echo \yii\bootstrap\Alert::widget([
                        'body'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'body'),
                        'options'=>ArrayHelper::getValue(Yii::$app->session->getFlash('alert'), 'options'),
                    ])?>
                <?php endif; ?>
                <?php echo $content ?>
            </section><!-- /.content -->
        </aside><!-- /.right-side -->
    </div><!-- ./wrapper -->

<?php $this->endContent(); ?>