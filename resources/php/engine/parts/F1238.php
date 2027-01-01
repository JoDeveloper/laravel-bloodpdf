<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1238 {
public static function run($l0) {
$l2 = 0;
$l1 = (($l0 + 4294967231) & 0xFFFFFFFF) & 255;
if ((($l1 < 26))) { goto B2; }
if (((((($l0 + 4294967199) & 0xFFFFFFFF) & 255) < 26))) { goto B1; }
if (((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10))) { goto B11; }
$l1 = 62;
$l2 = 4294967295;
$l0 = $l0 & 255;
$t3 = ($l0 + 4294967253) & 0xFFFFFFFF;
if ($t3 === 0) { goto B2; } elseif ($t3 === 1) { goto B8; } elseif ($t3 === 2) { goto B2; } elseif ($t3 === 3) { goto B8; } elseif ($t3 === 4) { goto B9; } else { goto B10; }
B11:
$s0 = (($l0 + 4) & 0xFFFFFFFF) & 255;
return $s0;
B10:
if ((($l0 !== 95))) { goto B8; }
B9:
$l2 = 63;
B8:
$l1 = $l2;
B2:
$s0 = $l1;
return $s0;
B1:
return (($l0 & 255) + 4294967225) & 0xFFFFFFFF;
}
}
