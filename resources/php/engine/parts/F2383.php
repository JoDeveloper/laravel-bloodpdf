<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2383 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l1);
$l4 = (namespace\__loadI64($l1 + 16));
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
$t2 = namespace\__loadI64($l1 + 8);
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
if ((($l4 !== 10))) { goto B11; }
if (((namespace\f21($l6, 1059842, 10)))) { goto B11; }
$t6 = namespace\__loadI32($l0);
$t7 = namespace\__loadI64($l0 + 8);
$t8 = namespace\__loadI64($l0 + 16);
namespace\f315($t6, $t7, $t8);
namespace\__zero24($l0);
$l5 = 0;
goto B10;
B11:
if (((((namespace\f66($l1, 1231344)) & 1) === 0))) { goto B32; }
$l5 = 0;
$l4 = (\is_int($v64 = $l4 + -15) ? $v64 : namespace\__add64($l4, -15));
if ((((8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B10; }
$t12 = ($l4 & 0xFFFFFFFF);
if ($t12 === 0) { goto B41; } elseif ($t12 === 1) { goto B10; } elseif ($t12 === 2) { goto B40; } elseif ($t12 === 3) { goto B10; } elseif ($t12 === 4) { goto B31; } elseif ($t12 === 5) { goto B10; } elseif ($t12 === 6) { goto B10; } elseif ($t12 === 7) { goto B10; } elseif ($t12 === 8) { goto B30; } else { goto B41; }
B41:
$l7 = (namespace\__loadI328U((($l6 + 11) & 0xFFFFFFFF)));
if ((($l7 === 99))) { goto B45; }
if ((($l7 !== 115))) { goto B10; }
if (((namespace\f21($l6, 1057586, 15)))) { goto B10; }
goto B29;
B45:
if (((namespace\f21($l6, 1054529, 15)))) { goto B10; }
goto B29;
B40:
$t21 = ((namespace\__loadI328U((($l6 + 11) & 0xFFFFFFFF))) + 4294967185) & 0xFFFFFFFF;
if ($t21 === 0) { goto B62; } elseif ($t21 === 1) { goto B10; } elseif ($t21 === 2) { goto B10; } elseif ($t21 === 3) { goto B63; } else { goto B10; }
B63:
if (((namespace\f21($l6, 1052470, 17)))) { goto B10; }
goto B29;
B62:
if (((namespace\f21($l6, 1055077, 17)))) { goto B10; }
goto B29;
B32:
$l5 = 0;
if ((($l4 !== 23))) { goto B10; }
if ((((namespace\f21($l6, 1054521, 23)) === 0))) { goto B30; }
goto B10;
B31:
if (((namespace\f21($l6, 1054846, 19)))) { goto B10; }
goto B29;
B30:
$l5 = 0;
if (((namespace\f21($l6, 1054521, 23)))) { goto B10; }
B29:
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 40, $l4);
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B104; }
if ((($l4 !== -5764607523034234880))) { goto B103; }
B104:
namespace\f115(($l3 + 24) & 0xFFFFFFFF);
B103:
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l3 + 16, $l4);
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l3, (namespace\__loadI64($l2)));
if ((($l4 > 0))) { goto B120; }
if ((($l4 !== -5764607523034234880))) { goto B119; }
B120:
namespace\f115($l3);
$l4 = (namespace\__loadI64($l3 + 16));
B119:
$t44 = namespace\__loadI32($l3 + 24);
$t45 = namespace\__loadI32($l3 + 28);
$t46 = namespace\__loadI64($l3 + 32);
$t47 = namespace\__loadI64($l3 + 40);
$t48 = namespace\__loadI32($l3);
$t49 = namespace\__loadI32($l3 + 4);
$t50 = namespace\__loadI64($l3 + 8);
F1945::run($l0, $t44, $t45, $t46, $t47, $t48, $t49, $t50, $l4);
$l5 = 1;
B10:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l5;
}
}
