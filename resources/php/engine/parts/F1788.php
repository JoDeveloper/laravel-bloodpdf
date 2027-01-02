<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1788 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 0;
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B7; } elseif ($t0 === 1) { goto B6; } elseif ($t0 === 2) { goto B5; } elseif ($t0 === 3) { goto B4; } elseif ($t0 === 4) { goto B3; } else { goto B2; }
B7:
$s0 = (int)(($l0 >= ($l2 + (-0.01))));
return $s0;
B6:
$s0 = (int)(($l0 <= ($l2 + (0.01))));
return $s0;
B5:
$s0 = (int)(($l0 > ($l2 + (0.001))));
return $s0;
B4:
$s0 = (int)(($l0 < ($l2 + (-0.001))));
return $s0;
B3:
$l3 = (int)(((\abs(($l0 - $l2))) < (0.5)));
B2:
return $l3;
}
}
