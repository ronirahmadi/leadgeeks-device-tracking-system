<?php

namespace App\Support;

use App\Models\User;

class DeviceHistoryContext
{
    private static ?User $performer = null;

    private static bool $recordingEnabled = true;

    public static function setPerformer(?User $user): void
    {
        self::$performer = $user;
    }

    public static function getPerformer(): ?User
    {
        return self::$performer;
    }

    public static function disableRecording(): void
    {
        self::$recordingEnabled = false;
    }

    public static function enableRecording(): void
    {
        self::$recordingEnabled = true;
    }

    public static function isRecordingEnabled(): bool
    {
        return self::$recordingEnabled;
    }

    /**
     * @template TReturn
     *
     * @param  callable(): TReturn  $callback
     * @return TReturn
     */
    public static function runAs(?User $performer, callable $callback): mixed
    {
        $previousPerformer = self::$performer;

        self::setPerformer($performer);

        try {
            return $callback();
        } finally {
            self::setPerformer($previousPerformer);
        }
    }
}
