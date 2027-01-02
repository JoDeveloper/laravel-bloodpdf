<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F490 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
$l8 = (\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2));
if ((($l8 === 0))) { goto B8; }
namespace\f73(($l5 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, $l8, 0, 226903485);
$l6 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64($l5 + 24));
B8:
$l9 = ((($l5 + 56) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\__store24($l5 + 104, $l7, 0, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 0))) { goto B26; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B23; }
$l2 = (namespace\__loadI64((($l3 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l5 + 48, $l2);
namespace\__storeI64($l5 + 40, (namespace\__loadI64((($l3 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l5 + 32, (namespace\__loadI64((($l3 + 24) & 0xFFFFFFFF))));
if ((($l2 > 0))) { goto B41; }
if ((($l2 !== -5764607523034234880))) { goto B40; }
B41:
namespace\f115(($l5 + 32) & 0xFFFFFFFF);
$l2 = (namespace\__loadI64($l5 + 48));
B40:
$t11 = namespace\__loadI32($l5 + 32);
$t12 = namespace\__loadI32($l5 + 36);
$t13 = namespace\__loadI64($l5 + 40);
F829::run(($l5 + 104) & 0xFFFFFFFF, $l3, $t11, $t12, $t13, $l2);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
B26:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 72, $l7);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B68; }
if ((($l7 !== -5764607523034234880))) { goto B67; }
B68:
namespace\f115(($l5 + 56) & 0xFFFFFFFF);
B67:
namespace\__storeI64($l9 + 16, (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 8, (namespace\__loadI64((($l1 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9, (namespace\__loadI64((($l1 + 24) & 0xFFFFFFFF))));
$l7 = (namespace\__loadI64($l5 + 96));
if ((($l7 > 0))) { goto B83; }
if ((($l7 !== -5764607523034234880))) { goto B82; }
B83:
namespace\f115($l9);
B82:
$t25 = namespace\f69(($l5 + 104) & 0xFFFFFFFF, 48, 226903485);
namespace\__copy($__bloodpdfEngineM, $t25, ($l5 + 56) & 0xFFFFFFFF, 48);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
B23:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 120)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 104)));
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
