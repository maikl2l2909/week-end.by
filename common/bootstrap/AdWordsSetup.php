<?php

namespace common\bootstrap;

use Google\AdsApi\Common\Configuration;
use Google\AdsApi\Common\OAuth2TokenBuilder;
use Google\AdsApi\AdWords\AdWordsSession;
use Google\AdsApi\AdWords\AdWordsSessionBuilder;

class AdWordsSetup implements \yii\base\BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;
        
        $container->set(AdWordsSession::class, function () use ($app) {
            $configuration = new Configuration(
                $app->params['googleAdWords']
            );

            $oAuth2Credential = (new OAuth2TokenBuilder)
                ->from($configuration)
                ->build()
            ;
            
            return (new AdWordsSessionBuilder)
                ->from($configuration)
                ->withOAuth2Credential($oAuth2Credential)
                ->build()
            ;
        });
    }
}
