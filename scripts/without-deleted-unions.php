<?php
// Jane can't read "the object or a deleted stub", so the client gets the object, with an optional `deleted`.
// Usage: php scripts/without-deleted-unions.php <spec.json>
[, $specFile] = $argv;

// Decoded as objects, so empty {} stay objects when written back
$spec = json_decode(file_get_contents($specFile), false, 512, JSON_THROW_ON_ERROR);

foreach ($spec->paths as $operations) {
  foreach ($operations as $operation) {
    $body = $operation->responses->{'200'}->content->{'application/json'} ?? null;
    $refs = array_column($body->schema->anyOf ?? [], '$ref');
    $objects = array_values(array_diff($refs, ['#/components/schemas/DeletedResponse']));

    if (count($refs) !== 2 || count($objects) !== 1) {
      continue;
    }

    $body->schema = (object) ['$ref' => $objects[0]];
    $spec->components->schemas->{basename($objects[0])}->properties->deleted = (object) [
      'type' => 'boolean',
      'description' => 'Only on an erased object, always `true`.',
    ];
  }
}

file_put_contents($specFile, json_encode($spec, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
