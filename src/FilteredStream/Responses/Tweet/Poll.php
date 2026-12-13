<?php

namespace Spatie\TwitterLabs\FilteredStream\Responses\Tweet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Poll extends FlexibleDataTransferObject
{
    public string $id;

    public Options $options;

    public string $end_datetime;

    public int $duration_minutes;
}
