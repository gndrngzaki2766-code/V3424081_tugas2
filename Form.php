<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = "";
    var $jumField = 0;

    function __construct($action, $submit){
        $this->action = $action;
        $this->submit = $submit;
    }

    function displayForm(){
        echo "<form action='".$this->action."' method='post'>";
        echo "<table width='100%'>";
        for($i=0;$i<$this->jumField;$i++){
            echo "<tr>
                     <td align='right'>".$this->fields[$i]['label']."</td>
                     <td>".$this->fields[$i]['field']."</td>
                  </tr>";
        }
        echo "<tr><td colspan='2'><input type='submit' name='tombol' 
        value='".$this->submit."' ></td></tr>";
        echo "</table>";
        echo "</form>";
    }

    // input text
    function addText($name, $label){
        $field = "<input type='text' name='$name'>";
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }

    // input password
    function addPassword($name, $label){
        $field = "<input type='password' name='$name'>";
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }

    // input radio
    function addRadio($name, $label, $options=array()){
        $field = "";
        foreach($options as $val => $caption){
            $field .= "<input type='radio' name='$name' value='$val'> $caption ";
        }
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }

    // input checkbox
    function addCheckbox($name, $label, $options=array()){
        $field = "";
        foreach($options as $val => $caption){
            $field .= "<input type='checkbox' name='".$name."[]' value='$val'> $caption ";
        }
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }

    // dropdown / select
    function addSelect($name, $label, $options=array()){
        $field = "<select name='$name'>";
        foreach($options as $val => $caption){
            $field .= "<option value='$val'>$caption</option>";
        }
        $field .= "</select>";
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }

    // textarea
    function addTextarea($name, $label){
        $field = "<textarea name='$name' rows='4' cols='30'></textarea>";
        $this->fields[$this->jumField] = array('label'=>$label,'field'=>$field);
        $this->jumField++;
    }
}
?>
