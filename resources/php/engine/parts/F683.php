<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F683 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
namespace\f97(($l2 + 24) & 0xFFFFFFFF, $l3);
$t2 = namespace\__loadI32($l1);
$l1 = ($l4) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B15; }
$l4 = (namespace\__loadI328U($l1));
namespace\f99(($l2 + 24) & 0xFFFFFFFF, ((((($l4 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l4 | 32) : $l4);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B15:
$l5 = (namespace\__loadI32($l2 + 24));
$l3 = (namespace\__loadI64($l2 + 32));
F682::run($l2, (($l3 === 0)) ? 1299392 : $l5, $l3);
$l3 = (namespace\__loadI64($l2 + 16));
$l6 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI32($l2 + 4));
$l4 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 40)) === 0))) { goto B41; }
namespace\f85($l5);
B41:
namespace\__storeI32($l0, $l4);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
