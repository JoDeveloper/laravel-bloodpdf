<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1346 {
public static function run($l0, $l1, $l2) {
$t0 = namespace\__loadI32($l0);
$l3 = (namespace\__loadI64($l0 + 16));
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? $l0 : $t0;
$t2 = namespace\__loadI64($l0 + 8);
$l6 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t2;
$l3 = (\is_int($v64 = $l6 + -6) ? $v64 : namespace\__add64($l6, -6));
if ((((6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$t4 = ($l3 & 0xFFFFFFFF);
if ($t4 === 0) { goto B16; } elseif ($t4 === 1) { goto B8; } elseif ($t4 === 2) { goto B8; } elseif ($t4 === 3) { goto B14; } elseif ($t4 === 4) { goto B8; } elseif ($t4 === 5) { goto B8; } elseif ($t4 === 6) { goto B15; } else { goto B16; }
B16:
if (((namespace\f21($l5, 1055564, 6)))) { goto B8; }
$s0 = 12;
return $s0;
B15:
if (((namespace\f21($l5, 1052484, 12)))) { goto B8; }
$s0 = 13;
return $s0;
B14:
if ((((namespace\f21($l5, 1059156, 9)) === 0))) { goto B7; }
B8:
if (((F289::run($l0)) & 1)) { goto B7; }
if ((($l6 !== 5))) { goto B40; }
if ((((namespace\f21($l5, 1057026, 5)) === 0))) { goto B39; }
B40:
if (((F290::run($l0)) & 1)) { goto B39; }
$l0 = 0;
goto B6;
B39:
$l0 = 4;
goto B6;
B7:
$l0 = 8;
B6:
return ((($l2 & 255) ? 2 : 0) | ((int)((($l1 & 65535) > 599)))) | $l0;
}
}
