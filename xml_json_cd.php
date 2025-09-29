<?php
function xmlToArray(SimpleXMLElement $xml) {
    $jsonArray = [];

    // Handle attributes (convert to "_key" format)
    foreach ($xml->attributes() as $key => $value) {
        $jsonArray["_" . $key] = (string) $value;
    }

    // Handle child elements
    foreach ($xml->children() as $key => $child) {
        $childArray = xmlToArray($child);

        if (isset($jsonArray[$key])) {
            if (!is_array($jsonArray[$key]) || !isset($jsonArray[$key][0])) {
                $jsonArray[$key] = [$jsonArray[$key]];
            }
            $jsonArray[$key][] = $childArray;
        } else {
            $jsonArray[$key] = $childArray;
        }
    }

    // If no children and no attributes → return string
    if (!$xml->children() && !$xml->attributes()) {
        return (string) $xml;
    }

    return $jsonArray;
}

// Check if file is uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xmlfile'])) {
    $fileTmpPath = $_FILES['xmlfile']['tmp_name'];
    $fileName = $_FILES['xmlfile']['name'];

    // Load XML file
    $xml = simplexml_load_file($fileTmpPath);
    if (!$xml) {
        die("Error: Cannot read uploaded XML file.");
    }

    // Detect root name
    $rootName = $xml->getName();
    $result = [$rootName => xmlToArray($xml)];

    // Convert to JSON (pretty format)
    $json = json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // Save as .json with same name as uploaded file
    $jsonFileName = pathinfo($fileName, PATHINFO_FILENAME) . ".json";
    file_put_contents($jsonFileName, $json);

    // Show JSON in browser (preserving formatting)
    header('Content-Type: application/json');
    echo $json;

    // OR: to show message instead of raw JSON
    // echo "File converted and saved as $jsonFileName";
} else {
    echo "No file uploaded.";
}
