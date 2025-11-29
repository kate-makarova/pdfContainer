<?php

namespace PdfContainer;

use PdfContainer\models\Subtask;
use PdfContainer\models\Task;

class ProcessTask
{
    public function handle(string $taskJson)
    {
        $task = Task::fromJson($taskJson);
        /** @var Subtask $subtask */
        foreach($task->subtasks as $subtask) {

        }
    }
}