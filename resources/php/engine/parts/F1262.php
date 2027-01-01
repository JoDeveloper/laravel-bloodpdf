<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1262 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l3 = (\is_int($v64 = $l2 - $l1) ? $v64 : namespace\__sub64($l2, $l1));
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B1; }
$l4 = 0;
$l3 = (\is_int($v64 = $l3 + -5) ? $v64 : namespace\__add64($l3, -5));
if ((((13 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
$t2 = ($l3 & 0xFFFFFFFF);
if ($t2 === 0) { goto B15; } elseif ($t2 === 1) { goto B6; } elseif ($t2 === 2) { goto B6; } elseif ($t2 === 3) { goto B14; } elseif ($t2 === 4) { goto B13; } elseif ($t2 === 5) { goto B12; } elseif ($t2 === 6) { goto B6; } elseif ($t2 === 7) { goto B11; } elseif ($t2 === 8) { goto B16; } elseif ($t2 === 9) { goto B6; } elseif ($t2 === 10) { goto B6; } elseif ($t2 === 11) { goto B6; } elseif ($t2 === 12) { goto B6; } elseif ($t2 === 13) { goto B10; } else { goto B15; }
B16:
if (((F1263::run($l0, $l1, $l2, 1220944)) & 1)) { goto B20; }
if (((((F1263::run($l0, $l1, $l2, 1220992)) & 1) === 0))) { goto B6; }
B20:
$s0 = 3;
return $s0;
B15:
$s0 = ((F1263::run($l0, $l1, $l2, 1220728)) & 1) ? 2 : 0;
return $s0;
B14:
$s0 = ((F1263::run($l0, $l1, $l2, 1220920)) & 1) ? 2 : 0;
return $s0;
B13:
$l4 = 1;
if (((F1263::run($l0, $l1, $l2, 1220752)) & 1)) { goto B6; }
$s0 = ((F1263::run($l0, $l1, $l2, 1221136)) & 1) ? 3 : 0;
return $s0;
B12:
$s0 = ((F1263::run($l0, $l1, $l2, 1220800)) & 1) ? 3 : 0;
return $s0;
B11:
$s0 = (F1263::run($l0, $l1, $l2, 1221064)) & 1;
return $s0;
B10:
$l4 = ((F1263::run($l0, $l1, $l2, 1220824)) & 1) ? 3 : 0;
B6:
$s0 = $l4;
return $s0;
B1:
namespace\f45(1496789287, 1);
namespace\__trap();
}
}
