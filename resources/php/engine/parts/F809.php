<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F809 {
public static function run($l0, $l1) {
$l2 = 0;
if (((((($l1 + 4294967293) & 0xFFFFFFFF) & 255) > 3))) { goto B2; }
$l2 = $l1;
goto B1;
B2:
if (((((($l0 + 4294967293) & 0xFFFFFFFF) & 255) >= 4))) { goto B8; }
$s0 = $l0;
return $s0;
B8:
$l2 = 1;
if (((($l1 & 255) === 1))) { goto B1; }
if (((($l0 & 255) === 1))) { goto B1; }
$l2 = 2;
if (((($l1 & 255) === 2))) { goto B1; }
$s0 = ((($l0 & 255) === 2)) ? 2 : 0;
return $s0;
B1:
return $l2;
}
}
