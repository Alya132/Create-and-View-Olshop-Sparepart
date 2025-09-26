<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = "";
	var $attributes;
	var $idForm;
    var $jumField = 0;
	

    function __construct($action="",$idForm="", $submit ) {
        $this->action = $action;
		$this->idForm = $idForm;
        $this->submit = $submit;
    }

    function displayForm() {
    echo "<form action='".$this->action."' method='post' id='".$this->idForm."'>";
    for ($i = 0; $i < $this->jumField; $i++) {
        $field = $this->fields[$i];

        echo "<div class='mb-3'>";
        echo "<label for='".$field['name']."'>".$field['label']."</label>";

        switch ($field['type']) {
            case 'text':
            case 'password':
            case 'number':
                echo "<input type='".$field['type']."' name='".$field['name']."' id='".$field['name']."' ".$field['attributes'].">";
                break;

            case 'textarea':
                echo "<textarea name='".$field['name']."' id='".$field['name']."' ".$field['attributes']."></textarea>";
                break;

            case 'select':
                echo "<select name='".$field['name']."' id='".$field['name']."' ".$field['attributes'].">";
                foreach ($field['options'] as $val => $caption) {
                    echo "<option value='$val'>$caption</option>";
                }
                echo "</select>";
                break;

            case 'radio':
                foreach ($field['options'] as $val => $caption) {
                    echo "<div class='form-check'>
                            <input class='form-check-input' type='radio' name='".$field['name']."' id='".$field['name']."_$val' value='$val' ".$field['attributes'].">
                            <label class='form-check-label' for='".$field['name']."_$val'>$caption</label>
                          </div>";
                }
                break;

            case 'checkbox':
                foreach ($field['options'] as $val => $caption) {
                    echo "<div class='form-check'>
                            <input class='form-check-input' type='checkbox' name='".$field['name']."[]' id='".$field['name']."_$val' value='$val' ".$field['attributes'].">
                            <label class='form-check-label' for='".$field['name']."_$val'>$caption</label>
                          </div>";
                }
                break;
        }

        echo "</div>";
    }


    echo "<div class='float-end'><button type='submit' form='".$this->idForm."' class='btn btn-primary'>".$this->submit."</button></div>";
    echo "</form>";
}


    // $type = text, password, textarea, radio, checkbox, select
    // $options = array('value'=>'Label') untuk radio/checkbox/select
    function addField($name, $label, $type='text', $options=array(),$attributes="") {
        $this->fields[$this->jumField]['name'] = $name;
        $this->fields[$this->jumField]['label'] = $label;
        $this->fields[$this->jumField]['type'] = $type;
        $this->fields[$this->jumField]['options'] = $options;
		$this->fields[$this->jumField]['attributes'] = $attributes;
        $this->jumField++;
    }
}
?>
