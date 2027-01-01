<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F470 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l1 === 4294967295))) { goto B11; }
if ((($l3 > 63))) { goto B11; }
$l5 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B11; }
$l6 = (namespace\__loadI32($l0 + 144));
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = ((namespace\__loadI328U((($l7 + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { goto B20; } elseif ($t6 === 1) { goto B21; } else { goto B11; }
B21:
F471::run($l4, $l0, $l1);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l5);
$l8 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l8);
$l3 = (namespace\__loadI32($l4 + 4));
namespace\__storeI32($l4 + 28, $l3);
$l1 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l1);
$l9 = (namespace\__loadI64($l2 + 16));
$t12 = namespace\__loadI64($l2 + 8);
if ((((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t12) !== 0))))) { goto B42; }
if ((namespace\__ltu64(-6917529027641081857, $l5))) { goto B42; }
namespace\__storeI64($l2 + 16, $l5);
namespace\__storeI64($l2 + 8, $l8);
namespace\__storeI32($l2 + 4, $l3);
namespace\__storeI32($l2, $l1);
goto B11;
B42:
$l3 = (int)(($l5 < -6917529027641081856));
F469::run($l2, ($l3) ? (($l4 + 24) & 0xFFFFFFFF) : $l1, ($l3) ? (((($l5 >> 56) & 255)) & 31) : $l8, 965773511);
if ((($l5 < 1))) { goto B11; }
if ((((namespace\__loadI64($l4 + 40)) < 1))) { goto B11; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
goto B11;
B20:
$l10 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32((($l7 + 4) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l3;
if ((($l1 === 4294967295))) { goto B11; }
F470::run($l0, $l1, $l2, $l10);
$l3 = 4294967295;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { continue 1; }
$l3 = (namespace\__loadI32((((($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B11:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
