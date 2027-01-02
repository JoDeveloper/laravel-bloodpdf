<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2350 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = namespace\__loadI64($l0 + 2568);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\__storeI64($l0 + 2568, $l1);
B26:
$l4 = ($l0 + 1480) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1608) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1736) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1864) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1992) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 2120) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 2248) & 0xFFFFFFFF;
F2360::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f689($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l5 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 240) & 0xFFFFFFFF, 0, 128);
namespace\__zero24($l2 + 216);
namespace\__storeI64($l2 + 192, 0);
namespace\__storeI64($l2 + 200, 0);
namespace\__storeI64($l2 + 208, 0);
namespace\__storeI64($l2 + 168, 0);
namespace\__storeI64($l2 + 176, 0);
namespace\__storeI64($l2 + 184, 0);
$l6 = ($l0 + 984) & 0xFFFFFFFF;
$l7 = ($l0 + 960) & 0xFFFFFFFF;
$l8 = ($l0 + 936) & 0xFFFFFFFF;
$l9 = ($l0 + 776) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l0 + 984));
$l11 = (namespace\__loadI64($l0 + 992));
$l12 = (namespace\__loadI32($l0 + 936));
$l13 = (namespace\__loadI32($l0 + 960));
$l14 = (namespace\__loadI64($l0 + 968));
$l15 = (namespace\__loadI64($l0 + 944));
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l5;
if ((($l3 === $l4))) { goto B93; }
F597::run($l2, $l9, $l4);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l1 = (namespace\__loadI64($l2));
if (((($l1 & 255) !== 1))) { continue 1; }
$l1 = (($l1 >> 32) & 4294967295);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B91; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B92; }
$l17 = ((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32((($l13 + $l17) & 0xFFFFFFFF)));
if ((($l18 === 0))) { continue 1; }
$l17 = (namespace\__loadI32((($l12 + $l17) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI32($l2 + 224));
$l1 = (namespace\__loadI64($l2 + 176));
namespace\__storeI6432((namespace\f69(($l2 + 216) & 0xFFFFFFFF, 4, 2502992345)), $l1);
namespace\__storeI32((namespace\f69(($l2 + 192) & 0xFFFFFFFF, 4, 2502992345)), $l18);
$l1 = (\is_int($v64 = $l11 - $l17) ? $v64 : namespace\__sub64($l11, $l17));
$l20 = ((($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 0 : $l1;
$l17 = ($l10 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B129; }
if ((($l20 === 0))) { goto B90; }
$l1 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l2 + 32, $l1);
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l17)));
if ((($l1 > 0))) { goto B144; }
if ((($l1 !== -5764607523034234880))) { goto B143; }
B144:
namespace\f115(($l2 + 16) & 0xFFFFFFFF);
$l1 = (namespace\__loadI64($l2 + 32));
B143:
$l22 = (namespace\__loadI64($l2 + 24));
$l23 = namespace\__add64($l16, ((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $l22));
if (((($l23 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B89; }
$l16 = (namespace\__loadI64($l2 + 16));
$l18 = (namespace\f69(($l2 + 168) & 0xFFFFFFFF, 24, 2502992345));
namespace\__storeI64($l18 + 16, $l1);
namespace\__storeI64($l18 + 8, $l22);
namespace\__storeI64($l18, $l16);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l17 = ($l17 + 24) & 0xFFFFFFFF;
$l16 = $l23;
continue 1;
}
B129:
F264::run(($l2 + 240) & 0xFFFFFFFF, $l4, $l19);
continue 1;
}
B93:
namespace\f689($l9);
namespace\__copy($__bloodpdfEngineM, $l9, ($l2 + 240) & 0xFFFFFFFF, 128);
if ((((namespace\__loadI64($l0 + 952)) === 0))) { goto B179; }
namespace\f80($l12);
B179:
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 224)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 216)));
if ((((namespace\__loadI64($l0 + 976)) === 0))) { goto B191; }
namespace\f80($l13);
B191:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l7, (namespace\__loadI64($l2 + 192)));
$t42 = namespace\__loadI32($l0 + 984);
$t43 = namespace\__loadI64($l0 + 992);
$t44 = namespace\__loadI64($l0 + 1000);
namespace\f315($t42, $t43, $t44);
namespace\__storeI64($l0 + 1040, $l16);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 176)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 168)));
$l4 = ($l0 + 2376) & 0xFFFFFFFF;
namespace\f689($l4);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 128);
F1473::run(($l0 + 2584) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l0 + 2624));
$l16 = (namespace\__loadI64($l0 + 2616));
$l17 = (namespace\__loadI32($l0 + 2608));
$l4 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 64))) { goto B226; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B88; }
if ((($l21 !== 0))) { goto B233; }
namespace\__store24($l2 + 40, 0, $l16, $l17);
namespace\f579(($l2 + 40) & 0xFFFFFFFF, $l16, $l16, 2502992345);
$l17 = (namespace\__loadI32($l2 + 40));
$l16 = (namespace\__loadI64($l2 + 48));
$l21 = (namespace\__loadI64($l2 + 56));
namespace\__store24($l0 + 2608, $l21, $l16, $l17);
B233:
namespace\__storeI32((($l17 + $l4) & 0xFFFFFFFF), 4294967295);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B226:
F165::run(($l0 + 2632) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
return;
B92:
namespace\f48(1251496172, 97);
namespace\__trap();
B91:
namespace\f48(1251496172, 90);
namespace\__trap();
B90:
namespace\f48(1251496172, 127);
namespace\__trap();
B89:
namespace\f45(1251496172, 138);
namespace\__trap();
B88:
namespace\f48(1251496172, 190);
namespace\__trap();
}
}
