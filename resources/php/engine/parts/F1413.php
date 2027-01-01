<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1413 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f78(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, 5, 0, 2714000461);
$l3 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l3);
$t2 = namespace\__loadF64($l1);
$t3 = namespace\__loadF64($l1 + 8);
F1300::run($l0, $t2, $t3);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l3 = 3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B19; }
$t5 = namespace\__loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
$t6 = namespace\__loadF64($l1);
F1301::run($l0, $t5, $t6);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
B19:
F1302::run($l0);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
