<?php

    $levels = ['Beginner', 'Intermediate', 'Advanced'];

    function formatDuration($weeks) {
      return (int) $weeks === 1 ? "1 week" : $weeks . "weeks";
    };

?>