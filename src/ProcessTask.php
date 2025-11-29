<?php

class ProcessTask
{
    public function handle(string $taskJson)
    {
        $task = Task::fromJson($taskJson);
    }
}