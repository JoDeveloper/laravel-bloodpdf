<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2291 {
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
$l2 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = namespace\__loadI64($l0 + 2304);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B23; }
namespace\__storeI64($l0 + 2304, $l1);
B23:
$l4 = ($l0 + 1216) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1344) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1600) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1728) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1856) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l2 + 40) & 0xFFFFFFFF, 128);
$l4 = ($l0 + 1984) & 0xFFFFFFFF;
F2298::run(($l2 + 40) & 0xFFFFFFFF, $l4, $l3);
namespace\f622($l4);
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
$l12 = (namespace\__loadI32($l0 + 960));
$l13 = (namespace\__loadI64($l0 + 968));
$l14 = (namespace\__loadI32($l0 + 936));
$l15 = (namespace\__loadI64($l0 + 944));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l5;
if ((($l16 === $l3))) { goto B89; }
F545::run($l2, $l9, $l16);
$l5 = ($l16 + 1) & 0xFFFFFFFF;
$l1 = (namespace\__loadI64($l2));
if (((($l1 & 255) !== 1))) { continue 1; }
$l1 = (($l1 >> 32) & 4294967295);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B87; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B88; }
$l17 = ((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32((($l14 + $l17) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI32((($l12 + $l17) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI32($l2 + 224));
$l1 = (namespace\__loadI64($l2 + 176));
namespace\__storeI6432((namespace\f74(($l2 + 216) & 0xFFFFFFFF, 4, 2502992345)), $l1);
namespace\__storeI32((namespace\f74(($l2 + 192) & 0xFFFFFFFF, 4, 2502992345)), $l17);
$l1 = (\is_int($v64 = $l11 - $l4) ? $v64 : namespace\__sub64($l11, $l4));
$l19 = ((($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 0 : $l1;
$l4 = ($l10 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B123; }
if ((($l19 === 0))) { goto B86; }
$l20 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l2 + 32, $l20);
namespace\__storeI64($l2 + 24, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4)));
if ((($l20 > 0))) { goto B138; }
if ((($l20 !== -5764607523034234880))) { goto B137; }
B138:
namespace\f73(($l2 + 16) & 0xFFFFFFFF);
B137:
$l17 = (namespace\f74(($l2 + 168) & 0xFFFFFFFF, 24, 2502992345));
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l17, (namespace\__loadI64($l2 + 16)));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B123:
F291::run(($l2 + 240) & 0xFFFFFFFF, $l16, $l18);
continue 1;
}
B89:
namespace\f622($l9);
namespace\__copy($__bloodpdfEngineM, $l9, ($l2 + 240) & 0xFFFFFFFF, 128);
if ((((namespace\__loadI64($l0 + 952)) === 0))) { goto B166; }
namespace\f85($l14);
B166:
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 224)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 216)));
if ((((namespace\__loadI64($l0 + 976)) === 0))) { goto B178; }
namespace\f85($l12);
B178:
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l2 + 200)));
namespace\__storeI64($l7, (namespace\__loadI64($l2 + 192)));
$t40 = namespace\__loadI32($l0 + 984);
$t41 = namespace\__loadI64($l0 + 992);
$t42 = namespace\__loadI64($l0 + 1000);
namespace\f344($t40, $t41, $t42);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 176)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 168)));
$l4 = ($l0 + 2112) & 0xFFFFFFFF;
namespace\f622($l4);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 128);
$l1 = (namespace\__loadI64($l0 + 2328));
if ((($l1 === 0))) { goto B84; }
if ((((namespace\__loadI64($l0 + 2336)) === 0))) { goto B85; }
$l4 = (namespace\__loadI32($l0 + 2320));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B212; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
F2299::run($l4);
$l4 = ($l4 + 64) & 0xFFFFFFFF;
continue 1;
}
B212:
namespace\__storeI64($l0 + 2328, 0);
goto B84;
B88:
namespace\f48(1251496172, 95);
namespace\__trap();
B87:
namespace\f48(1251496172, 88);
namespace\__trap();
B86:
namespace\f48(1251496172, 119);
namespace\__trap();
B85:
$l4 = ($l0 + 2320) & 0xFFFFFFFF;
namespace\__zero24($l4);
B84:
$l20 = (namespace\__loadI64($l0 + 2360));
$l19 = (namespace\__loadI64($l0 + 2352));
$l17 = (namespace\__loadI32($l0 + 2344));
$l4 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 64))) { goto B249; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B248; }
if ((($l20 !== 0))) { goto B256; }
namespace\__store24($l2 + 40, 0, $l19, $l17);
F527::run(($l2 + 40) & 0xFFFFFFFF, $l19, $l19, 2502992345);
$l17 = (namespace\__loadI32($l2 + 40));
$l19 = (namespace\__loadI64($l2 + 48));
$l20 = (namespace\__loadI64($l2 + 56));
namespace\__store24($l0 + 2344, $l20, $l19, $l17);
B256:
namespace\__storeI32((($l17 + $l4) & 0xFFFFFFFF), 4294967295);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B249:
F169::run(($l0 + 2368) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 368) & 0xFFFFFFFF;
return;
B248:
namespace\f48(1251496172, 167);
namespace\__trap();
}
}
