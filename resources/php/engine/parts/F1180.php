<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1180 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1468::run($l0, $l1);
$t0 = namespace\__loadI64($l1 + 144);
F1467::run(($l0 + 4448) & 0xFFFFFFFF, $t0);
$t1 = namespace\__loadI64($l1 + 152);
F1467::run(($l0 + 4472) & 0xFFFFFFFF, $t1);
$t2 = namespace\__loadI64($l1 + 160);
F527::run(($l0 + 4424) & 0xFFFFFFFF, $t2);
$t3 = namespace\__loadI64($l1 + 168);
F503::run(($l0 + 4760) & 0xFFFFFFFF, $t3);
$t4 = namespace\__loadI64($l1 + 176);
F1200::run(($l0 + 4784) & 0xFFFFFFFF, $t4);
$l3 = (namespace\__loadI64($l1 + 184));
$l4 = (namespace\__loadI64($l0 + 4816));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
$l5 = (namespace\__loadI32($l0 + 4808));
if ((((namespace\__loadI64($l0 + 4824)) === 0))) { goto B29; }
$l5 = ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l4))) { goto B28; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
F2380::run($l5);
$l5 = ($l5 + 72) & 0xFFFFFFFF;
continue 1;
}
B29:
if ((($l3 !== 0))) { goto B44; }
$l5 = ($l0 + 4808) & 0xFFFFFFFF;
namespace\__zero24($l5);
goto B19;
B44:
namespace\__store24($l2 + 8, 0, $l3, $l5);
F2424::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l3);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 4808, (namespace\__loadI64($l2 + 24)), $l4, $l5);
goto B19;
B28:
namespace\__storeI64($l0 + 4816, $l3);
B19:
$t16 = namespace\__loadI64($l1 + 136);
F494::run(($l0 + 4352) & 0xFFFFFFFF, $t16);
F493::run(($l0 + 2776) & 0xFFFFFFFF, $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
