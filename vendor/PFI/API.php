<?php

require_once VENDOR . '/PFI/exceptions.php';
require_once VENDOR . '/PFI/constants.php';
require_once VENDOR . '/PFI/tools.php';
require_once VENDOR . '/PFI/Curl.php';
class API {

    // Demande à Curl d'envoyer la requête et gère les exceptions de connexion
    // Va éventuellement gérer l'authentification avec l'API
    private static function loginAndRequest(
        string $method, 
        string $route, 
        array $headers = [], 
        array|string $data = [],
        int $connectTimeout = 3,
        int $timeout = 5
    ){
        
        try {

            $headers[] = 'X-Api-Key: ' . PFI_API_KEY;

            // Fait la requête à l'API
            $response = Curl::send(
                method: $method,
                route: $route,
                headers: $headers,
                data: $data,
                connectTimeout: $connectTimeout,
                timeout: $timeout
            );
                     
            [$status, $headers, $body] = array_values($response);

            return [
                'status' => $status,
                'headers' => $headers,
                'body' => $body
            ];     

        } catch (ApiConnectTimeoutException | ApiResponseTimeoutException | ApiUnavailableException $e) {

            // Pour le moment on ne fait rien            

        } 
        catch (Exception $e) {
            throw $e;
        }

    }

    // Cette fonction va retourner une liste d'items ou une liste vide
    public static function getItems() : array {

        // Utilisation de paramètre nommés 
        // car certains paramètres sont optionnels et ont une valeur par défaut
        
        $response = API::loginAndRequest(
            method: HTTP_METHOD_GET,
            route: API_DOMAIN . ROUTE_ITEM
        );
       
        [$status, $headers, $data] = array_values($response);

        if ($status === HTTP_STATUS_OK && $headers[HTTP_HEADER_CONTENT_TYPE] === CONTENT_TYPE_APPLICATION_JSON) {

            return $data;

        }

        // Dans les cas d'erreurs on va retourner un tableau vide
        // pour que la fonction qui appelle la fonction ne soit pas affectée
        return [];
        
    }
    
    // Cette fonction va retourner une liste de commande ou une liste vide
    public static function getOrders() : array {

        // Utilisation de paramètre nommés 
        // car certains paramètres sont optionnels et ont une valeur par défaut
        
        $response = API::loginAndRequest(
            method: HTTP_METHOD_GET,
            route: API_DOMAIN . ROUTE_ORDER
        );
       
        [$status, $headers, $data] = array_values($response);

        if ($status === HTTP_STATUS_OK && $headers[HTTP_HEADER_CONTENT_TYPE] === CONTENT_TYPE_APPLICATION_JSON) {

            return $data;

        }

        // Dans les cas d'erreurs on va retourner un tableau vide
        // pour que la fonction qui appelle la fonction ne soit pas affectée
        return [];
        
    }

    // Cette fonction va retourner une commmande et ses details
    public static function getOrderDetails($orderId) : array {

        // Utilisation de paramètre nommés 
        // car certains paramètres sont optionnels et ont une valeur par défaut
        
        $response = API::loginAndRequest(
            method: HTTP_METHOD_GET,
            route: API_DOMAIN . ROUTE_ORDER . '/' . $orderId
        );
       
        [$status, $headers, $data] = array_values($response);

        if ($status === HTTP_STATUS_OK && $headers[HTTP_HEADER_CONTENT_TYPE] === CONTENT_TYPE_APPLICATION_JSON) {

            return $data;

        }

        // Dans les cas d'erreurs on va retourner un tableau vide
        // pour que la fonction qui appelle la fonction ne soit pas affectée
        return [];
        
    }

    // Cette fonction va retourner une commmande et ses details
    public static function updateOrder($orderId, $status) : bool {
        
        $response = API::loginAndRequest(
            method: HTTP_METHOD_PATCH,
            route: API_DOMAIN . ROUTE_ORDER . '/' . $orderId,
            headers: [HTTP_HEADER_CONTENT_TYPE . ': ' . CONTENT_TYPE_APPLICATION_JSON],
            data: ['status' => $status]
        );

        if (!$response) {
            return false;
        }

        return $response['status'] === 204 || $response['status'] === HTTP_STATUS_OK;
        
    }

    public static function createOrder($orderData){

        $response = API::loginAndRequest(
            method: HTTP_METHOD_POST,
            route: API_DOMAIN . ROUTE_ORDER,
            headers: [HTTP_HEADER_CONTENT_TYPE . ': ' . CONTENT_TYPE_APPLICATION_JSON],
            data: $orderData
        );

        if (!$response) {
            return false;
        }

        [$status, $headers, $body] = array_values($response);

        if ($status === 201 || $status === HTTP_STATUS_OK) {
            return $body;
        }

        return false;
    }

}