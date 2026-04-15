<?php

class Controller
{
    /**
     * Cargar un modelo
     */
    protected function model($model)
    {
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model();
    }

    /**
     * Cargar un servicio con inyección de dependencias automática
     */
    protected function service($serviceName)
    {
        $servicePath = __DIR__ . '/../services/' . $serviceName . '.php';

        if (!file_exists($servicePath)) {
            throw new Exception("Service {$serviceName} not found");
        }

        require_once $servicePath;

        // Resolver dependencias automáticamente
        $reflection = new ReflectionClass($serviceName);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $serviceName();
        }

        $params = $constructor->getParameters();
        $dependencies = [];

        foreach ($params as $param) {
            $type = $param->getType();
            if ($type && !$type->isBuiltin()) {
                $dependencyName = $type->getName();
                // Intenta cargar como repositorio o servicio
                $dependencies[] = $this->resolveDependency($dependencyName);
            }
        }

        return new $serviceName(...$dependencies);
    }

    /**
     * Resolver dependencia automáticamente (repositorio o servicio)
     */
    private function resolveDependency($className)
    {
        // Primero intenta como repositorio
        $repoPath = __DIR__ . '/../repositories/' . $className . '.php';
        if (file_exists($repoPath)) {
            require_once $repoPath;
            return new $className();
        }

        // Luego intenta como servicio
        $servicePath = __DIR__ . '/../services/' . $className . '.php';
        if (file_exists($servicePath)) {
            require_once $servicePath;

            // Resolver dependencias del servicio recursivamente
            $reflection = new ReflectionClass($className);
            $constructor = $reflection->getConstructor();

            if ($constructor === null) {
                return new $className();
            }

            $params = $constructor->getParameters();
            $serviceDeps = [];

            foreach ($params as $param) {
                $type = $param->getType();
                if ($type && !$type->isBuiltin()) {
                    $serviceDeps[] = $this->resolveDependency($type->getName());
                }
            }

            return new $className(...$serviceDeps);
        }

        throw new Exception("Dependency {$className} not found in repositories or services");
    }

    /**
     * Cargar un repositorio
     */
    protected function repository($repositoryName)
    {
        $repoPath = __DIR__ . '/../repositories/' . $repositoryName . '.php';

        if (!file_exists($repoPath)) {
            throw new Exception("Repository {$repositoryName} not found");
        }

        require_once $repoPath;
        return new $repositoryName();
    }

    protected function view($view, $data = [])
    {
        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function redirect($route)
    {
        header('Location: index.php?route=' . $route);
        exit;
    }

    /**
     * Retornar respuesta JSON
     */
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
