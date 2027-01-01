<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2494 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
if (((($l0 & 255) === 0))) { goto B2; }
if ((($l2 === 0))) { goto B2; }
$l3 = ($l0 + 4294967295) & 0xFFFFFFFF;
if ((!namespace\__ltu64(($l3 & 255), $l2))) { goto B2; }
$l0 = (namespace\__loadI328U((($l1 + ($l3 & 255)) & 0xFFFFFFFF)));
B2:
return $l0;
}
}
