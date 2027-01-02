<?php
/**
 * Router.php
 * -------------
 * Creates route objects for API
 * endpoints
 * **/


declare(strict_types=1);

class Router {

    private array $_routes = [];

    public function get(string $url, callable|array $options = []): void {}
    public function post(string $url, callable|array $options = []): void {}
    public function put(string $url, callable|array $options = []): void {}
    public function patch(string $url, callable|array $options = []): void {}
    public function delete(string $url, callable|array $options = []): void {}

    public function add_route(string $method, string $uri, callable|array $options = []): void {}
    public function handle_request(string $method, string $uri, callable|array $options = []): void {}

}
?>