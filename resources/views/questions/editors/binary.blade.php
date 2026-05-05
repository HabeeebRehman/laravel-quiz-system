@include('questions.editors._options_builder', [
    'correctMode' => 'radio',
    'defaultLabels' => ['Yes', 'No'],
    'lockRows' => true, // binary is always exactly 2 options
])
