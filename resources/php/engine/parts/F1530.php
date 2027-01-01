<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1530 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l4 = $l3 - $l4;
if (((($l0 & 1) === 0))) { goto B1; }
if (((($l1 & 1) === 0))) { goto B4; }
$s0 = (($l4 >= (0.0))) ? ($l4 * (0.5)) : (($l7 & 1) ? $l4 : (0.0));
return $s0;
B4:
$l4 = $l4 - $l6;
$s0 = (($l4 >= (0.0))) ? $l4 : (($l7 & 1) ? $l4 : (0.0));
return $s0;
B1:
if (($l1 & 1)) { goto B14; }
$t3 = (($l2 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t3 === 0) { goto B21; } elseif ($t3 === 1) { goto B20; } elseif ($t3 === 2) { goto B19; } elseif ($t3 === 3) { goto B18; } else { goto B17; }
B21:
$s0 = ($l7 & 1) ? $l5 : ($l4 - $l6);
return $s0;
B20:
$s0 = ($l8 & 1) ? ($l4 - $l6) : $l5;
return $s0;
B19:
$s0 = ($l8 & 1) ? $l5 : ($l4 - $l6);
return $s0;
B18:
$s0 = $l5 + ((($l4 - $l5) - $l6) * (0.5));
return $s0;
B17:
$s0 = ($l7 & 1) ? ($l4 - $l6) : $l5;
return $s0;
B14:
return ((($l4 - $l5) >= (0.0))) ? $l5 : (($l7 & 1) ? $l4 : $l5);
}
}
