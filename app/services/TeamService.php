<?php

class TeamService
{
    private $teamRepository;

    public function __construct(TeamRepository $teamRepository)
    {
        $this->teamRepository = $teamRepository;
    }

    /**
     * Obtener todos los equipos activos
     */
    public function getAllTeams()
    {
        return $this->teamRepository->getAllActive();
    }

    /**
     * Crear equipo
     */
    public function createTeam($name)
    {
        return $this->teamRepository->create([
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Actualizar equipo
     */
    public function updateTeam($id, $name)
    {
        return $this->teamRepository->update($id, ['name' => $name]);
    }

    /**
     * Eliminar equipo
     */
    public function deleteTeam($id)
    {
        return $this->teamRepository->delete($id);
    }

    /**
     * Obtener equipo por ID
     */
    public function getTeamById($id)
    {
        return $this->teamRepository->getById($id);
    }
}
