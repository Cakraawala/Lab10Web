<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $action;
    private $submit;
    private $multipart = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /*
     * $atribut (Latihan 2):
     *   "required" => true      -> menambahkan atribut required
     *   "default"  => "nilai"   -> nilai awal field (select, textarea, text, date)
     */
    public function addField($name, $label, $type = "text", $options = [], $atribut = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";
        if ($type === "file") $this->multipart = true;

        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "required" => !empty($atribut["required"]),
            "default"  => $atribut["default"] ?? null
        ];
    }

    // field tersembunyi, misalnya id data atau token CSRF
    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    // mengisi ulang nilai form (misalnya dari $_POST atau data database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function nilai($field)
    {
        return $this->values[$field["name"]] ?? $field["default"];
    }

    public function displayForm()
    {
        $enctype = $this->multipart ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';
        foreach ($this->hidden as $name => $value) {
            echo '<input type="hidden" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }
        echo '<table class="form">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? ' required' : '';
            $nilai = $this->nilai($field);

            echo '<tr><td><label>' . $this->e($field["label"])
                . ($field["required"] ? ' <span class="wajib">*</span>' : '')
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($nilai) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$nilai) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $cek = ((string)$v === (string)$nilai) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $cek . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $dipilih = (array)($nilai ?? []);
                    foreach ($field["options"] as $v => $label) {
                        $cek = in_array((string)$v, array_map('strval', $dipilih), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $cek . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // password tidak diisi ulang demi keamanan
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($nilai) . '"' . $req . '>';
                    break;
                case "file":
                    echo '<input type="file" name="' . $name . '" accept=".jpg,.jpeg,.png,.gif">';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($nilai) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td></td><td><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
