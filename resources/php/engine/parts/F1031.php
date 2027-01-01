<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1031 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1028::run(($l2 + 72) & 0xFFFFFFFF, $l1, 44);
namespace\__zero24($l2 + 48);
$l3 = (namespace\__loadI64($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 80));
$l5 = $l4;
$l6 = (namespace\__loadI32($l2 + 72));
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B24; }
F1660::run($l2, $l1);
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 40, $l7);
$l8 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 32, $l8);
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l2)));
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8) === 0))) { goto B39; }
$l9 = (namespace\f74(($l2 + 48) & 0xFFFFFFFF, 24, 4231558281));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 24)));
goto B38;
B39:
if ((($l7 < 1))) { goto B38; }
namespace\f64(($l2 + 24) & 0xFFFFFFFF);
B38:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B24:
namespace\f325($l6, $l4, $l3);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 48)));
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
