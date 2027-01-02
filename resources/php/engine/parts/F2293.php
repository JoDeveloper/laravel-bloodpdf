<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2293 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI32($l1);
$l3 = (namespace\__loadI64($l1 + 8));
$l4 = (int)(($l3 === 0));
$l5 = ($l4) ? 1299584 : $t0;
if ((($l4 === 0))) { goto B16; }
$l6 = 0;
goto B15;
B16:
$l7 = ((($l3 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l3 : 4;
$l4 = ((((($l3 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l6))) { goto B28; }
$t4 = namespace\__loadI328S($l4);
if (((($t4 >= 0x80000000 ? $t4 - 0x100000000 : $t4) <= namespace\__s32(4294967231)))) { goto B27; }
$l7 = $l6;
B28:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B14; }
$l6 = namespace\__add64($l3, ($l7 ^ -1));
$l4 = (namespace\__loadI328S((($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(4294967295)))) { goto B14; }
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l7 = 2;
if (((($l4 & 4294967264) === 4294967232))) { goto B45; }
$l7 = ((($l4 & 4294967280) === 4294967264)) ? 3 : (((($l4 & 4294967288) === 4294967280)) ? 4 : 1);
B45:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B14; }
goto B15;
B27:
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B15:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B14; }
$l9 = ($l0 + 736) & 0xFFFFFFFF;
$l4 = ($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l3))) { goto B63; }
$l5 = (namespace\__loadI328U($l4));
namespace\__storeI328((namespace\f69($l9, 1, 4218998185)), $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B63:
namespace\__storeI64($l1 + 8, $l6);
B14:
F734::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l2 + 24));
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI32($l2 + 8));
if ((((namespace\__loadI64($l0 + 728)) < 1))) { goto B86; }
namespace\f64(($l0 + 712) & 0xFFFFFFFF);
B86:
namespace\__storeI64($l0 + 808, 0);
namespace\__storeI32($l0 + 716, 0);
namespace\__storeI32($l0 + 712, $l4);
namespace\__storeI64($l0 + 720, $l3);
namespace\__storeI64($l0 + 728, $l6);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
