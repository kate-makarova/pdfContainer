<?php

namespace PdfContainer\models;

class Task
{
    public \DateTime $date;
    public SubtaskCollection $subtasks;
    public function __construct()
    {
        $this->subtasks = new SubtaskCollection([]);
    }

    public static function fromJson(string $taskJson): Task
    {
        $task = new Task();
        $obj = json_decode($taskJson, true);

        $task->date = DateTime::createFromFormat('Y-m-d H:i:s', $obj['date']);

        $subtaskObjs = $obj['subtasks'];
        foreach ($subtaskObjs as $subtaskObj) {
            $subtask = new Subtask();
            $subtask->category = $subtaskObj['category'];
            $subtask->number = $subtaskObj['number'];
            $task->subtasks->addSubtask($subtask);
        }
        return $task;
    }
}