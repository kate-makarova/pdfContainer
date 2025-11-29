<?php

class Subtask
{
    public string $category;
    public int $number;
}

class SubtaskCollection implements \IteratorAggregate
{
    private array $subtasks;
    public function __construct(array $subtasks)
    {
        $this->subtasks = $subtasks;
    }
    public function getSubtasks(): array
    {
        return $this->subtasks;
    }
    public function setSubtasks(array $subtasks): void
    {
        $this->subtasks = $subtasks;
    }
    public function getSubtask(int $index): Subtask
    {
        return $this->subtasks[$index];
    }
    public function addSubtask(Subtask $subtask): void
    {
        $this->subtasks[] = $subtask;
    }
    public function getIterator(): \Iterator
    {
        return new \ArrayIterator($this->subtasks);
    }
}