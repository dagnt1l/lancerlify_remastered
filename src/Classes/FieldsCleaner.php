<?php

class FieldsCleaner
{
    // Is empty
    public function isEmpty(...$fields)
    {
        // Strat using variables out of function
        global $errors;

        foreach ($fields as $field) {
            if (empty($field)) {
                // Push the value in array
                array_push($errors, 'الرجاء ملء الحقول الفارغة');
                break;
            }
        }
    }

    // Maximum length
    public function maximumLength($field, $maxLength)
    {
        // Strat using variables out of function
        global $errors;

        $field = preg_replace('/ /i', '', $field);

        if (strlen($field) > $maxLength) {
            // Push the value in array
            array_push($errors, "الحد المسموح هو: $maxLength حرف");
        }
    }

    // Minimum length
    public function minimumLength($field, $minLength)
    {
        // Strat using variables out of function
        global $errors;

        if (strlen($field) < $minLength) {
            // Push the value in array
            array_push($errors, "الرجاء كتابة $minLength حرف على الاقل");
        }
    }
}
