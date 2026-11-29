<?php

// Méthodes HTTP
const HTTP_METHOD_GET = 'GET';
const HTTP_METHOD_POST = 'POST';
const HTTP_METHOD_PUT = 'PUT';
const HTTP_METHOD_PATCH = 'PATCH';
const HTTP_METHOD_DELETE = 'DELETE';

// Statut HTTP
const HTTP_STATUS_OK = 200;

// En-têtes HTTP
const HTTP_HEADER_ACCEPT = 'accept';
const HTTP_HEADER_CONTENT_TYPE = 'content-type';

// Types de contenu
const CONTENT_TYPE_APPLICATION_JSON = 'application/json';
const CONTENT_TYPE_TEXT_PLAIN = 'text/plain';

// Routes de base
// Dans ce projet on va garder les routes au plus simple possible
const ROUTE_ITEM = '/item';
const ROUTE_ORDER = '/order';

// API domain
const API_DOMAIN = 'http://localhost:3010';
const API_CDN = 'http://cdn.pfi.com';

// API Key
$ini_array = parse_ini_file('api.ini', true);
define('PFI_API_KEY', $ini_array['api']['key']);

