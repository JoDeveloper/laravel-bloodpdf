<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1656 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$t0 = $l1 & 255;
if ($t0 === 0) { goto B3; } elseif ($t0 === 1) { goto B0; } elseif ($t0 === 2) { goto B2; } elseif ($t0 === 3) { goto B1; } else { goto B3; }
B3:
$l7 = 1;
$l5 = (F1669::run($l4, $l5, $l0));
if (((($l5 & 255) === 1))) { goto B8; }
$l5 = (F1669::run($l2, $l3, $l0));
$l7 = $l5 & 4294967295;
B8:
$s0 = $l7 | ($l5 & -4294967296);
return $s0;
B2:
$l5 = 1;
$l7 = (F1669::run($l6, $l7, $l0));
if (((($l7 & 255) === 1))) { goto B21; }
$l7 = (F1669::run($l2, $l3, $l0));
$l5 = $l7 & 4294967295;
B21:
$s0 = $l5 | ($l7 & -4294967296);
return $s0;
B1:
if (((((F830::run($l4, $l5, $l0)) & 1) === 0))) { goto B0; }
$s0 = 0;
return $s0;
B0:
return (F1669::run($l2, $l3, $l0));
}
}
