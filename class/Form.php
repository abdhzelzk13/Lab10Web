
<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $attributes = [],
        $default = ""
    ) {
        $allowed = [
            "text",
            "password",
            "textarea",
            "select",
            "radio",
            "checkbox",
            "date",
            "number"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "attributes" => $attributes,
            "default" => $default
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) .
             '" method="POST">';

        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $type = $field["type"];
            $value = $field["default"];
            $attributes = $field["attributes"];

            $required = !empty($attributes["required"])
                ? " required"
                : "";

            echo "<tr>";
            echo "<td><label>" . $label . "</label></td>";
            echo "<td>";

            switch ($type) {
                case "textarea":
                    echo '<textarea name="' . $name . '"'
                        . $required . '>'
                        . $this->e($value)
                        . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"'
                        . $required . '>';

                    foreach ($field["options"] as $option) {
                        $selected = ($value == $option)
                            ? " selected"
                            : "";

                        echo '<option value="' .
                            $this->e($option) . '"' .
                            $selected . '>' .
                            $this->e($option) .
                            '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $option) {
                        $checked = ($value == $option)
                            ? " checked"
                            : "";

                        echo '<label>';
                        echo '<input type="radio" name="' .
                            $name . '" value="' .
                            $this->e($option) . '"' .
                            $checked . $required . '>';
                        echo $this->e($option);
                        echo '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $option) {
                        $checked = (
                            is_array($value) &&
                            in_array($option, $value)
                        ) ? " checked" : "";

                        echo '<label>';
                        echo '<input type="checkbox" name="' .
                            $name . '[]" value="' .
                            $this->e($option) . '"' .
                            $checked . '>';
                        echo $this->e($option);
                        echo '</label> ';
                    }
                    break;

                default:
                    echo '<input type="' . $type .
                        '" name="' . $name .
                        '" value="' . $this->e($value) .
                        '"' . $required . '>';
                    break;
            }

            echo "</td>";
            echo "</tr>";
        }

        echo '<tr><td></td><td>';
        echo '<button type="submit">' .
            $this->e($this->submit) .
            '</button>';
        echo '</td></tr>';

        echo '</table>';
        echo '</form>';
    }
}
