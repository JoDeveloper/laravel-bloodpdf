<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2243 {
public static function run() {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l0 = ($__bloodpdfEngineG0 - 1056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l0;
$l1 = (namespace\__loadI32(0 + 1299080));
$l2 = (namespace\__loadI64(0 + 1297488));
F57::run(($l0 + 24) & 0xFFFFFFFF, (int)(($l1 === 0)), $l2);
$l3 = (namespace\__loadI64(0 + 1298848));
namespace\__storeI64($l0 + 16, $l3);
if ((($l3 === 0))) { goto B25; }
namespace\__storeI64(0 + 1298848, 0);
B25:
namespace\__storeI64($l0 + 120, 0);
F2244::run(($l0 + 440) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 744, 0);
namespace\__zero24($l0 + 720);
F2245::run($l0);
$l4 = (namespace\__loadI64($l0 + 8));
$l5 = (namespace\__loadI64($l0));
$l6 = (F2246::run(344, 32));
if ((($l6 === 0))) { goto B44; }
goto B43;
B44:
$l7 = (namespace\__loadI64($l0 + 440));
namespace\__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
goto B42;
B43:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t10 = (namespace\__loadI32(0 + 1297792));
if ($t10 === 0) { goto B63; } elseif ($t10 === 1) { continue 1; } elseif ($t10 === 2) { goto B60; } else { continue 1; }
B63:
$l8 = (namespace\__loadI32(0 + 1297792));
namespace\__storeI32(0 + 1297792, ($l8) ? $l8 : 1);
if (($l8)) { continue 1; }
break;
}
$l9 = (F2246::run(65536, 64));
if ((($l9 === 0))) { goto B58; }
$l10 = ($l9 & 0xFFFFFFFF);
$l8 = $l10;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((65535 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B82; }
namespace\__fill($__bloodpdfEngineM, $l8, 0, 65536);
namespace\__deadline();
$l8 += 65536;
$l3 = 65536;
continue 1;
}
B82:
$l3 = $l9 ^ (namespace\__mul64(1297536, -7046029254386353131));
$l7 = (F2247::run(namespace\__add64($l3, 4354685564936845354)));
namespace\__storeI64($l10, 1024);
namespace\__storeI64((($l10 + 56) & 0xFFFFFFFF), 5210476010630239282);
$t17 = F2247::run(namespace\__add64($l3, -2691343689449507777));
namespace\__storeI64((($l10 + 24) & 0xFFFFFFFF), $t17);
namespace\__storeI64((($l10 + 16) & 0xFFFFFFFF), $l7);
$t18 = F2248::run($l9);
namespace\__storeI64((($l10 + 8) & 0xFFFFFFFF), ($t18 << (20 & 63)) | 1);
namespace\__storeI64(0 + 1297800, $l9);
namespace\__storeI64(0 + 1297808, 1);
namespace\__storeI64(0 + 1297816, 0);
namespace\__storeI32(0 + 1297792, 2);
goto B59;
B60:
$l9 = (namespace\__loadI64(0 + 1297800));
if ((($l9 === 0))) { goto B57; }
$l10 = ($l9 & 0xFFFFFFFF);
B59:
$l3 = 0;
$l11 = 0;
if ((((namespace\__loadI64((($l10 + 56) & 0xFFFFFFFF))) !== 5210476010630239282))) { goto B56; }
$l12 = (namespace\__loadI64($l10));
if ((($l12 === 0))) { goto B57; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (namespace\__loadI64(0 + 1297816));
$l3 = $l11 & 4294967295;
if ((($l3 !== 0))) { goto B131; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI64(0 + 1297808));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B57; }
$l7 = (namespace\__loadI64(0 + 1297808));
namespace\__storeI64(0 + 1297808, (($l7 === $l3)) ? ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1))) : $l7);
if ((($l7 !== $l3))) { continue 1; }
break;
}
if ((($l3 === 0))) { goto B57; }
$l7 = namespace\__add64($l9, ($l3 << (6 & 63)));
goto B128;
B131:
$l7 = namespace\__add64($l9, ($l3 << (6 & 63)));
if (((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B127; }
$l13 = (\is_int($v64 = $l7 + 48) ? $v64 : namespace\__add64($l7, 48));
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B126; }
$t34 = namespace\__loadI6432U((($l13 & 0xFFFFFFFF)));
$l13 = (namespace\__loadI64(0 + 1297816));
$l8 = (int)(($l13 === $l11));
namespace\__storeI64(0 + 1297816, ($l8) ? (namespace\__add64((($l11 & -4294967296) | $t34), 4294967296)) : $l13);
if ((($l8 === 0))) { continue 1; }
break;
}
B128:
if ((((int)((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) & 1)) { goto B125; }
$l7 = (namespace\__loadI64((($l7 & 0xFFFFFFFF))));
if ((((65535 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B174; }
$l11 = (namespace\__loadI64((($l10 + 8) & 0xFFFFFFFF)));
if ((($l11 !== 0))) { goto B173; }
$l11 = ((F2248::run($l9)) << (20 & 63)) | 1;
goto B173;
B174:
$l11 = (($l7 >> 16) & 281474976710655);
B173:
if (((($l11 & 1048575) === 0))) { goto B57; }
goto B56;
B127:
namespace\f45(137618537, 32);
namespace\__trap();
B126:
namespace\f45(137618537, 40);
namespace\__trap();
B125:
namespace\f45(210963326, 26);
namespace\__trap();
B58:
namespace\__storeI32(0 + 1297792, 0);
B57:
$l3 = 0;
$l11 = 0;
B56:
if ((($l3 !== 0))) { goto B217; }
$l3 = (\is_int($v64 = $l6 + -8) ? $v64 : namespace\__add64($l6, -8));
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B216; }
F16::run((namespace\__loadI32((($l3 & 0xFFFFFFFF)))));
$l7 = (namespace\__loadI64($l0 + 440));
namespace\__copy($__bloodpdfEngineM, ($l0 + 752) & 0xFFFFFFFF, ($l0 + 448) & 0xFFFFFFFF, 304);
goto B42;
B217:
$l8 = ($l6 & 0xFFFFFFFF);
namespace\__storeI64($l8 + 24, 8);
namespace\__storeI64($l8 + 16, 312);
namespace\__storeI64($l8 + 8, $l11);
namespace\__storeI64($l8, 4777280506599853908);
$l8 = 1;
if (((1 === 0))) { goto B215; }
namespace\__copy($__bloodpdfEngineM, (((\is_int($v64 = $l6 + 32) ? $v64 : namespace\__add64($l6, 32))) & 0xFFFFFFFF), ($l0 + 440) & 0xFFFFFFFF, 312);
$l10 = 0;
$l7 = 0;
$l9 = (namespace\__loadI64(0 + 1297800));
if ((($l9 === 0))) { goto B41; }
$l14 = ($l9 & 0xFFFFFFFF);
if ((((namespace\__loadI64((($l14 + 56) & 0xFFFFFFFF))) !== 5210476010630239282))) { goto B41; }
$t53 = namespace\__loadI64($l14);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B41; }
$l7 = namespace\__add64($l9, ($l3 << (6 & 63)));
if (((($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B214; }
$l13 = (F2249::run());
$l9 = (\is_int($v64 = $l7 + 8) ? $v64 : namespace\__add64($l7, 8));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B213; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), $l6);
$l9 = (\is_int($v64 = $l7 + 16) ? $v64 : namespace\__add64($l7, 16));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B212; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), 312);
$l9 = (\is_int($v64 = $l7 + 24) ? $v64 : namespace\__add64($l7, 24));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B211; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), $l5);
$l9 = (\is_int($v64 = $l7 + 32) ? $v64 : namespace\__add64($l7, 32));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B210; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), $l4);
$l9 = (\is_int($v64 = $l7 + 40) ? $v64 : namespace\__add64($l7, 40));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B209; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), $l13);
$l9 = (\is_int($v64 = $l7 + 48) ? $v64 : namespace\__add64($l7, 48));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B208; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), 8);
$l9 = (\is_int($v64 = $l7 + 56) ? $v64 : namespace\__add64($l7, 56));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B207; }
namespace\__storeI64((($l9 & 0xFFFFFFFF)), 4777280506599853908);
$t64 = ($l7 & 0xFFFFFFFF);
$l7 = $l11 << (16 & 63);
namespace\__storeI64($t64, $l7 | 1);
$t65 = namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF));
$t66 = $l7 | $l3;
$l3 = $t65;
$l11 = (namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF)));
$l7 = (F2250::run($t66, $l3, $l11));
if ((($l7 !== 0))) { goto B41; }
$l7 = (F2250::run(0, $l3, $l11));
goto B41;
B216:
namespace\f45(552677431, 10);
namespace\__trap();
B215:
namespace\f45(496015838, 65);
namespace\__trap();
B214:
namespace\f45(1949917047, 21);
namespace\__trap();
B213:
namespace\f45(1949917047, 40);
namespace\__trap();
B212:
namespace\f45(1949917047, 46);
namespace\__trap();
B211:
namespace\f45(1949917047, 52);
namespace\__trap();
B210:
namespace\f45(1949917047, 58);
namespace\__trap();
B209:
namespace\f45(1949917047, 64);
namespace\__trap();
B208:
namespace\f45(1949917047, 70);
namespace\__trap();
B207:
namespace\f45(1949917047, 76);
namespace\__trap();
B42:
$l10 = 1;
$l8 = 0;
B41:
namespace\__storeI64($l0 + 128, $l7);
namespace\__storeI328($l0 + 120, $l10);
namespace\__copy($__bloodpdfEngineM, ($l0 + 136) & 0xFFFFFFFF, ($l0 + 752) & 0xFFFFFFFF, 304);
if (($l8)) { goto B337; }
F2251::run(($l0 + 120) & 0xFFFFFFFF);
$l7 = 0;
B337:
if ((((namespace\__loadI32(0 + 1299080)) === 0))) { goto B343; }
if (((namespace\__loadI32(0 + 1297480)))) { goto B348; }
namespace\__storeI64(0 + 1297488, $l2);
goto B347;
B348:
F55::run($l2);
B347:
if (($l1)) { goto B343; }
F56::run();
B343:
F58::run(($l0 + 24) & 0xFFFFFFFF);
$t77 = namespace\__loadI64(0 + 1298848);
$l3 = (namespace\__loadI64($l0 + 16));
if ((($t77 === $l3))) { goto B362; }
namespace\__storeI64(0 + 1298848, $l3);
B362:
$__bloodpdfEngineG0 = ($l0 + 1056) & 0xFFFFFFFF;
return $l7;
}
}
