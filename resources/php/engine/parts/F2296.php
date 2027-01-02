<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2296 {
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
$l0 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l0;
$l1 = (namespace\__loadI32(0 + 1299592));
$l2 = (namespace\__loadI64(0 + 1298000));
F57::run(($l0 + 32) & 0xFFFFFFFF, (int)(($l1 === 0)), $l2);
$l3 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l0 + 24, $l3);
if ((($l3 === 0))) { goto B25; }
namespace\__storeI64(0 + 1299360, 0);
B25:
namespace\__storeI64($l0 + 128, 0);
F2297::run(($l0 + 472) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 800, 0);
namespace\__zero24($l0 + 776);
F2298::run(($l0 + 8) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l0 + 16));
$l5 = (namespace\__loadI64($l0 + 8));
$l6 = (F2299::run(368, 32));
if ((($l6 === 0))) { goto B44; }
goto B43;
B44:
$l3 = (namespace\__loadI64($l0 + 472));
namespace\__copy($__bloodpdfEngineM, ($l0 + 808) & 0xFFFFFFFF, ($l0 + 480) & 0xFFFFFFFF, 328);
goto B42;
B43:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t10 = (namespace\__loadI32(0 + 1298304));
if ($t10 === 0) { goto B64; } elseif ($t10 === 1) { continue 1; } elseif ($t10 === 2) { goto B61; } else { continue 1; }
B64:
$l7 = (namespace\__loadI32(0 + 1298304));
namespace\__storeI32(0 + 1298304, ($l7) ? $l7 : 1);
if (($l7)) { continue 1; }
break;
}
$l8 = (F2299::run(65536, 64));
if ((($l8 === 0))) { goto B59; }
$l9 = ($l8 & 0xFFFFFFFF);
$l7 = $l9;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((65535 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B83; }
namespace\__storeI64($l7, 0);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
continue 1;
}
B83:
$l3 = $l8 ^ (namespace\__mul64(1298048, -7046029254386353131));
$l10 = (F2300::run(namespace\__add64($l3, 4354685564936845354)));
namespace\__storeI64($l9, 1024);
namespace\__storeI64((($l9 + 56) & 0xFFFFFFFF), 5210476010630239282);
$t17 = F2300::run(namespace\__add64($l3, -2691343689449507777));
namespace\__storeI64((($l9 + 24) & 0xFFFFFFFF), $t17);
namespace\__storeI64((($l9 + 16) & 0xFFFFFFFF), $l10);
$t18 = F2301::run($l8);
namespace\__storeI64((($l9 + 8) & 0xFFFFFFFF), ($t18 << (20 & 63)) | 1);
namespace\__storeI64(0 + 1298312, $l8);
namespace\__storeI64(0 + 1298320, 1);
namespace\__storeI64(0 + 1298328, 0);
namespace\__storeI32(0 + 1298304, 2);
goto B60;
B61:
$l8 = (namespace\__loadI64(0 + 1298312));
if ((($l8 === 0))) { goto B58; }
$l9 = ($l8 & 0xFFFFFFFF);
B60:
$l11 = 0;
$l10 = 0;
if ((((namespace\__loadI64((($l9 + 56) & 0xFFFFFFFF))) !== 5210476010630239282))) { goto B56; }
$l12 = (namespace\__loadI64($l9));
if ((($l12 === 0))) { goto B58; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (namespace\__loadI64(0 + 1298328));
$l3 = $l11 & 4294967295;
if ((($l3 !== 0))) { goto B131; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI64(0 + 1298320));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B58; }
$l10 = (namespace\__loadI64(0 + 1298320));
namespace\__storeI64(0 + 1298320, (($l10 === $l3)) ? ((\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1))) : $l10);
if ((($l10 !== $l3))) { continue 1; }
break;
}
if ((($l3 === 0))) { goto B58; }
$l10 = namespace\__add64($l8, ($l3 << (6 & 63)));
goto B128;
B131:
$l10 = namespace\__add64($l8, ($l3 << (6 & 63)));
if (((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B127; }
$l13 = (\is_int($v64 = $l10 + 48) ? $v64 : namespace\__add64($l10, 48));
if (((($l13 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B126; }
$t34 = namespace\__loadI6432U((($l13 & 0xFFFFFFFF)));
$l13 = (namespace\__loadI64(0 + 1298328));
$l7 = (int)(($l13 === $l11));
namespace\__storeI64(0 + 1298328, ($l7) ? (namespace\__add64((($l11 & -4294967296) | $t34), 4294967296)) : $l13);
if ((($l7 === 0))) { continue 1; }
break;
}
B128:
if ((((int)((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) & 1)) { goto B125; }
$l11 = 0;
$l10 = (((namespace\__loadI64((($l10 & 0xFFFFFFFF)))) >> 16) & 281474976710655);
if ((($l10 !== 0))) { goto B174; }
$l10 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
if ((($l10 !== 0))) { goto B174; }
$l10 = ((F2301::run($l8)) << (20 & 63)) | 1;
B174:
if (((($l10 & 1048575) === 0))) { goto B57; }
$l11 = $l3;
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
B59:
namespace\__storeI32(0 + 1298304, 0);
B58:
$l11 = 0;
B57:
$l10 = 0;
B56:
if ((($l11 !== 0))) { goto B216; }
$l3 = (\is_int($v64 = $l6 + -8) ? $v64 : namespace\__add64($l6, -8));
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B215; }
F16::run((namespace\__loadI32((($l3 & 0xFFFFFFFF)))));
$l3 = (namespace\__loadI64($l0 + 472));
namespace\__copy($__bloodpdfEngineM, ($l0 + 808) & 0xFFFFFFFF, ($l0 + 480) & 0xFFFFFFFF, 328);
goto B42;
B216:
$l7 = ($l6 & 0xFFFFFFFF);
namespace\__storeI64($l7 + 24, 8);
namespace\__storeI64($l7 + 16, 336);
namespace\__storeI64($l7 + 8, $l10);
namespace\__storeI64($l7, 4777280506599853908);
$l7 = 1;
if (((1 === 0))) { goto B214; }
namespace\__copy($__bloodpdfEngineM, (((\is_int($v64 = $l6 + 32) ? $v64 : namespace\__add64($l6, 32))) & 0xFFFFFFFF), ($l0 + 472) & 0xFFFFFFFF, 336);
$l9 = 0;
$l3 = 0;
$l8 = (namespace\__loadI64(0 + 1298312));
if ((($l8 === 0))) { goto B41; }
$l14 = ($l8 & 0xFFFFFFFF);
if ((((namespace\__loadI64((($l14 + 56) & 0xFFFFFFFF))) !== 5210476010630239282))) { goto B41; }
$t53 = namespace\__loadI64($l14);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B41; }
$l3 = namespace\__add64($l8, ($l11 << (6 & 63)));
if (((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B213; }
$l13 = (F2302::run());
$l8 = (\is_int($v64 = $l3 + 8) ? $v64 : namespace\__add64($l3, 8));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B212; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), $l6);
$l8 = (\is_int($v64 = $l3 + 16) ? $v64 : namespace\__add64($l3, 16));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B211; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), 336);
$l8 = (\is_int($v64 = $l3 + 24) ? $v64 : namespace\__add64($l3, 24));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B210; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), $l5);
$l8 = (\is_int($v64 = $l3 + 32) ? $v64 : namespace\__add64($l3, 32));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B209; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), $l4);
$l8 = (\is_int($v64 = $l3 + 40) ? $v64 : namespace\__add64($l3, 40));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B208; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), $l13);
$l8 = (\is_int($v64 = $l3 + 48) ? $v64 : namespace\__add64($l3, 48));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B207; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), 8);
$l8 = (\is_int($v64 = $l3 + 56) ? $v64 : namespace\__add64($l3, 56));
if (((($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B206; }
namespace\__storeI64((($l8 & 0xFFFFFFFF)), 4777280506599853908);
$t64 = ($l3 & 0xFFFFFFFF);
$l3 = $l10 << (16 & 63);
namespace\__storeI64($t64, $l3 | 1);
$l10 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$t66 = namespace\__loadI64((($l14 + 24) & 0xFFFFFFFF));
$t67 = $l3 | $l11;
$l11 = $t66;
$l3 = (F2303::run($t67, $l10, $l11));
if ((($l3 !== 0))) { goto B41; }
$l3 = (F2303::run(0, $l10, $l11));
goto B41;
B215:
namespace\f45(552677431, 10);
namespace\__trap();
B214:
namespace\f45(496015838, 65);
namespace\__trap();
B213:
namespace\f45(1949917047, 21);
namespace\__trap();
B212:
namespace\f45(1949917047, 40);
namespace\__trap();
B211:
namespace\f45(1949917047, 46);
namespace\__trap();
B210:
namespace\f45(1949917047, 52);
namespace\__trap();
B209:
namespace\f45(1949917047, 58);
namespace\__trap();
B208:
namespace\f45(1949917047, 64);
namespace\__trap();
B207:
namespace\f45(1949917047, 70);
namespace\__trap();
B206:
namespace\f45(1949917047, 76);
namespace\__trap();
B42:
$l9 = 1;
$l7 = 0;
B41:
namespace\__storeI64($l0 + 136, $l3);
namespace\__storeI328($l0 + 128, $l9);
namespace\__copy($__bloodpdfEngineM, ($l0 + 144) & 0xFFFFFFFF, ($l0 + 808) & 0xFFFFFFFF, 328);
if (($l7)) { goto B336; }
F2304::run(($l0 + 128) & 0xFFFFFFFF);
$l3 = 0;
B336:
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B342; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B347; }
namespace\__storeI64(0 + 1298000, $l2);
goto B346;
B347:
F55::run($l2);
B346:
if (($l1)) { goto B342; }
F56::run();
B342:
F58::run(($l0 + 32) & 0xFFFFFFFF);
$t77 = namespace\__loadI64(0 + 1299360);
$l10 = (namespace\__loadI64($l0 + 24));
if ((($t77 === $l10))) { goto B361; }
namespace\__storeI64(0 + 1299360, $l10);
B361:
$__bloodpdfEngineG0 = ($l0 + 1136) & 0xFFFFFFFF;
return $l3;
}
}
