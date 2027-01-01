<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F54 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((((namespace\__loadI328U(0 + 1297080)) === 0))) { goto B11; }
$l2 = (namespace\__loadI32(0 + 1296548));
$l3 = (namespace\__loadI64(0 + 1296560));
$l4 = (int)(($l3 === 0));
$l5 = ($l4) ? 1296568 : $l2;
$l6 = (namespace\__loadI64(0 + 1296552));
if ((!namespace\__ltu64($l6, (($l4) ? 64 : $l3)))) { goto B22; }
$l7 = $l5;
goto B21;
B22:
$l8 = ($l4) ? 128 : ($l3 << (1 & 63));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B10; }
if ((((268435455 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B10; }
$l7 = (F15::run(((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF));
if ((($l7 === 0))) { goto B10; }
if ((($l6 === 0))) { goto B39; }
$l9 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B39; }
namespace\__copy($__bloodpdfEngineM, $l7, $l5, $l9);
B39:
if (($l4)) { goto B47; }
F10::run($l2);
B47:
namespace\__storeI64(0 + 1296560, $l8);
namespace\__storeI32(0 + 1296548, $l7);
B21:
$l4 = ($l7 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 4, $l1);
namespace\__storeI32($l4, $l0);
namespace\__storeI64(0 + 1296552, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)));
return;
B11:
namespace\__storeI328(0 + 1297080, 1);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$l1])($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (namespace\__loadI64(0 + 1296552));
if ((($l6 === 0))) { goto B64; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
namespace\__storeI64(0 + 1296552, $l6);
$t15 = namespace\__loadI32(0 + 1296548);
$l1 = (((((namespace\__loadI64(0 + 1296560)) === 0)) ? 1296568 : $t15) + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t17 = namespace\__loadI32($l1);
$t18 = namespace\__loadI32($l1 + 4);
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t18])($t17);
continue 1;
}
B64:
$l1 = (namespace\__loadI32(0 + 1296548));
if ((($l1 === 0))) { goto B83; }
F10::run($l1);
namespace\__storeI64(0 + 1296560, 0);
namespace\__storeI32(0 + 1296548, 0);
B83:
namespace\__storeI328(0 + 1297080, 0);
return;
B10:
F31::run(1097356);
namespace\__trap();
}
}
