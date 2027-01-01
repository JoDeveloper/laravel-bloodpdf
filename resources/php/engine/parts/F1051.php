<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1051 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (F1049::run($l0));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B8; }
$l0 = (($l2 === 170)) ? 4294967295 : ((($l2 > 203)) ? 4294967295 : $l2);
goto B7;
B8:
if (((((namespace\f66($l0, 1241760)) & 1) === 0))) { goto B16; }
namespace\__store24($l1 + 8, 0, 463, 1073831);
$l2 = (namespace\f63(($l1 + 8) & 0xFFFFFFFF, $l0));
if ((($l2 > 27))) { goto B16; }
$l0 = ($l2 + 300) & 0xFFFFFFFF;
goto B7;
B16:
$t6 = namespace\__loadI32($l0);
$l3 = (namespace\__loadI64($l0 + 16));
$l2 = (int)(($l3 < -6917529027641081856));
$l4 = ($l2) ? $l0 : $t6;
$t8 = namespace\__loadI64($l0 + 8);
$l5 = ($l2) ? (((($l3 >> 56) & 255)) & 31) : $t8;
$l3 = (\is_int($v64 = $l5 + -11) ? $v64 : namespace\__add64($l5, -11));
if ((!((4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B37; }
if ((($l5 !== 21))) { goto B36; }
if (((namespace\f21($l4, 1051994, 21)))) { goto B36; }
$l0 = 232;
goto B7;
B37:
$t13 = ($l3 & 0xFFFFFFFF);
if ($t13 === 0) { goto B51; } elseif ($t13 === 1) { goto B36; } elseif ($t13 === 2) { goto B36; } elseif ($t13 === 3) { goto B36; } elseif ($t13 === 4) { goto B52; } else { goto B51; }
B52:
if (((namespace\f21($l4, 1054444, 15)))) { goto B36; }
$l0 = 230;
goto B7;
B51:
if (((namespace\f21($l4, 1058546, 11)))) { goto B36; }
$l0 = 231;
goto B7;
B36:
$l0 = 4294967295;
B7:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
