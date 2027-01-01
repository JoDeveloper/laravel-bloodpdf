<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2554 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 448));
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
namespace\__storeI64($l0 + 448, $l2);
$t2 = namespace\__loadI64($l0 + 280);
$l3 = (namespace\__loadI32((((namespace\__loadI32($l0 + 440)) + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B8; }
$l3 = ((namespace\__loadI32($l0 + 272)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 27)) !== 1))) { goto B24; }
$l4 = (namespace\__loadI32($l0 + 600));
if (($l4)) { goto B23; }
B24:
$l3 = (namespace\__loadI3216U($l3 + 24));
$t12 = namespace\__loadI3216U($l0 + 638);
if ((($l3 !== $t12))) { goto B35; }
$l4 = (namespace\__loadI32($l0 + 608));
if (($l4)) { goto B22; }
B35:
$t16 = namespace\__loadI3216U($l0 + 640);
if ((($l3 !== $t16))) { goto B9; }
$l3 = (namespace\__loadI32($l0 + 612));
if ((($l3 === 0))) { goto B9; }
namespace\__storeI32($l0 + 612, ($l3 + 4294967295) & 0xFFFFFFFF);
goto B9;
B23:
namespace\__storeI32($l0 + 600, ($l4 + 4294967295) & 0xFFFFFFFF);
$t20 = namespace\__loadI64($l0 + 400);
$l3 = (namespace\__loadI3216U((($l3 + 24) & 0xFFFFFFFF)));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\__loadI32($l0 + 604));
if ((($l4 === 0))) { goto B9; }
namespace\__storeI64($l1 + 24, -5764607523034234880);
namespace\__storeI32($l1 + 12, 0);
$l3 = ((namespace\__loadI32($l0 + 392)) + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t26 = namespace\__loadI32($l3);
$l2 = (namespace\__loadI64($l3 + 16));
$l5 = (int)(($l2 < -6917529027641081856));
namespace\__storeI32($l1 + 8, ($l5) ? $l3 : $t26);
$t28 = namespace\__loadI64($l3 + 8);
namespace\__storeI64($l1 + 16, ($l5) ? (((($l2 >> 56) & 255)) & 31) : $t28);
if (((((F440::run(($l1 + 8) & 0xFFFFFFFF, 1249136)) & 1) === 0))) { goto B9; }
namespace\__storeI32($l0 + 604, ($l4 + 4294967295) & 0xFFFFFFFF);
goto B9;
B22:
namespace\__storeI32($l0 + 608, ($l4 + 4294967295) & 0xFFFFFFFF);
B9:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
B8:
namespace\f48(1922018177, 28);
namespace\__trap();
B7:
namespace\f48(1922018177, 47);
namespace\__trap();
}
}
