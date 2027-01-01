<?php

// Get query
function getQuery($query, $getType = 'assoc', $isPrepared = false, ...$values)
{
    // Set mysqli variable global
    global $mysqli;

    // Types array
    $typesArray = [];

    // Foreach loop to set the type to types array
    foreach ($values as $value) {
        // Push the value in array
        array_push($typesArray, gettype($value)[0]);
    }

    // If the query using prepare query
    if ($isPrepared) {
        // Get the informations from database
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(implode($typesArray), ...$values);
        $stmt->execute();

        // If get type associative array
        if ($getType == 'assoc') {
            return $stmt->get_result()->fetch_assoc();
        }
        // If get type is all arrays
        elseif ($getType == 'all') {
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    }
    // If the query not using prepare query
    elseif (!$isPrepared) {
        // Get the informations from database
        $get = $mysqli->query($query);

        // If get type associative array
        if ($getType == 'assoc') {
            return $get->fetch_assoc();
        }
        // If get type is all arrays
        elseif ($getType == 'all') {
            return $get->fetch_all(MYSQLI_ASSOC);
        }
    }

    $mysqli->close();
}

// Post query
function postQuery($query, $isPrepared = false, ...$values)
{
    // Set mysqli variable global
    global $mysqli;

    // Types array
    $typesArray = [];

    // Foreach loop to set the type to types array
    foreach ($values as $value) {
        // Push the value in array
        array_push($typesArray, gettype($value)[0]);
    }

    // If the query using prepare query
    if ($isPrepared) {
        // Send the informations to database
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param(implode($typesArray), ...$values);
        $stmt->execute();
    }
    // If the query not using prepare query
    elseif (!$isPrepared) {
        // Send the informations to database
        $stmt = $mysqli->query($query);
    }

    $mysqli->close();
}
