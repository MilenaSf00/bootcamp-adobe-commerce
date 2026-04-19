<?php
return array (
  'MAGE_MODE' => 'production',
  'cache_types' => 
  array (
    'compiled_config' => 1,
    'config' => 1,
    'layout' => 1,
    'block_html' => 1,
    'collections' => 1,
    'reflection' => 1,
    'db_ddl' => 1,
    'eav' => 1,
    'customer_notification' => 1,
    'config_integration' => 1,
    'config_integration_api' => 1,
    'graphql_query_resolver_result' => 1,
    'full_page' => 1,
    'config_webservice' => 1,
    'translate' => 1,
  ),
  'cache' => 
  array (
    'frontend' => 
    array (
      'default' => 
      array (
        'backend' => 'Cm_Cache_Backend_Redis',
        'backend_options' => 
        array (
          'server' => 'redis',
          'port' => '6379',
          'database' => 1,
          '_useLua' => true,
          'use_lua' => false,
        ),
        'id_prefix' => 'f53_',
      ),
      'page_cache' => 
      array (
        'backend' => 'Cm_Cache_Backend_Redis',
        'backend_options' => 
        array (
          'server' => 'redis',
          'port' => '6379',
          'database' => 2,
        ),
        'id_prefix' => 'f53_',
      ),
    ),
    'graphql' => 
    array (
      'id_salt' => 'F5ia2JdYgXiSBPhgqCDmAC5XzBNT7IhI',
    ),
    'allow_parallel_generation' => false,
  ),
  'cron' => 
  array (
  ),
  'remote_storage' => 
  array (
    'driver' => 'file',
  ),
  'backend' => 
  array (
    'frontName' => 'admin',
  ),
  'config' => 
  array (
    'async' => 0,
  ),
  'queue' => 
  array (
    'consumers_wait_for_messages' => 0,
  ),
  'crypt' => 
  array (
    'key' => 'base6452RzC2xZxxOjwlhYgRXGv1gY4NTsauUfDgWvVjZBaR4=',
  ),
  'db' => 
  array (
    'connection' => 
    array (
      'default' => 
      array (
        'host' => 'db',
        'username' => 'magento2',
        'dbname' => 'magento2',
        'password' => 'magento2',
      ),
      'indexer' => 
      array (
        'host' => 'db',
        'username' => 'magento2',
        'dbname' => 'magento2',
        'password' => 'magento2',
      ),
    ),
  ),
  'resource' => 
  array (
    'default_setup' => 
    array (
      'connection' => 'default',
    ),
  ),
  'x-frame-options' => 'SAMEORIGIN',
  'session' => 
  array (
    'save' => 'redis',
    'redis' => 
    array (
      'host' => 'redis',
      'port' => '6379',
      'database' => 0,
      'disable_locking' => 1,
    ),
  ),
  'lock' => 
  array (
    'provider' => 'db',
    'config' => 
    array (
      'prefix' => NULL,
    ),
  ),
  'directories' => 
  array (
    'document_root_is_pub' => true,
  ),
  'downloadable_domains' => 
  array (
    0 => 'magento2.docker',
  ),
  'install' => 
  array (
    'date' => 'Tue, 14 Apr 2026 04:52:34 +0000',
  ),
  'static_content_on_demand_in_production' => 0,
  'force_html_minification' => 1,
  'cron_consumers_runner' => 
  array (
    'cron_run' => false,
    'max_messages' => 10000,
    'consumers' => 
    array (
    ),
    'multiple_processes' => 
    array (
    ),
  ),
  'system' => 
  array (
    'default' => 
    array (
      'catalog' => 
      array (
        'search' => 
        array (
          'engine' => 'opensearch',
          'opensearch_server_hostname' => 'opensearch',
          'opensearch_server_port' => '9200',
        ),
      ),
    ),
  ),
);