<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1320 {
public static function run($l0, $l1) {
$l2 = 0;
if ((($l0 !== 102))) { goto B5; }
$l2 = 64257;
$t1 = ($l1 + 4294967194) & 0xFFFFFFFF;
if ($t1 === 0) { goto B3; } elseif ($t1 === 1) { goto B4; } elseif ($t1 === 2) { goto B4; } elseif ($t1 === 3) { goto B1; } elseif ($t1 === 4) { goto B4; } elseif ($t1 === 5) { goto B4; } elseif ($t1 === 6) { goto B2; } else { goto B4; }
B5:
if ((($l0 !== 1400))) { goto B4; }
if ((($l1 !== 1410))) { goto B4; }
$s0 = 58744;
return $s0;
B4:
$s0 = ((($l1 | $l0) < 32768)) ? ((((($l0 << (15 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) | 2147483648) : $l0;
return $s0;
B3:
$s0 = 64256;
return $s0;
B2:
$l2 = 64258;
B1:
return $l2;
}
}
