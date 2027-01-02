<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1216 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l5 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI64($l0 + 1592);
$l6 = (namespace\__loadI32($l1 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B15; }
namespace\__storeI32($l5 + 392, 4294967295);
namespace\__storeI32($l5 + 388, 4294967295);
namespace\__storeI64($l5 + 360, 0);
namespace\__storeI64($l5 + 368, 0);
namespace\__storeI64($l5 + 376, 0);
namespace\__storeI32($l5 + 396, (namespace\__loadI32((((namespace\__loadI32($l0 + 1584)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3048)));
if ((((namespace\__loadI328U($l1 + 106)) !== 8))) { goto B30; }
$l7 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l1 + 32, 0);
$l8 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 40, 0);
$l9 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l1 + 48, 0);
namespace\__storeI64($l5 + 376, $l9);
namespace\__storeI64($l5 + 368, $l8);
namespace\__storeI64($l5 + 360, $l7);
namespace\f442(0, 0, 0);
namespace\f150(0, 0, 0);
goto B29;
B30:
namespace\f439(($l5 + 360) & 0xFFFFFFFF, $l1);
B29:
$l10 = (namespace\__loadF64($l0 + 4920));
$t11 = namespace\__loadF64($l0 + 4896);
$l11 = (($l10 > (0.0))) ? ($l10 + $t11) : (0.0);
$l12 = ($l0 + 2840) & 0xFFFFFFFF;
$l13 = ($l0 + 1944) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l5 + 376));
$l8 = (namespace\__loadI64($l5 + 368));
$l14 = (namespace\__loadI32($l5 + 360));
$l1 = $l14;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== $l7))) { goto B72; }
$l4 = $l8;
goto B71;
B72:
namespace\__copy($__bloodpdfEngineM, ($l5 + 136) & 0xFFFFFFFF, $l1, 112);
if ((($l9 !== 0))) { goto B79; }
F424::run(($l5 + 136) & 0xFFFFFFFF);
B79:
namespace\__copy($__bloodpdfEngineM, ($l5 + 248) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF, 112);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B87; }
F1187::run($l0, ($l5 + 248) & 0xFFFFFFFF, ($l5 + 396) & 0xFFFFFFFF, ($l5 + 392) & 0xFFFFFFFF, ($l5 + 388) & 0xFFFFFFFF);
F1182::run($l5, $l0);
$t19 = namespace\__loadF64($l5 + 8);
$l10 = (namespace\__loadF64($l0 + 4904));
$t21 = namespace\__loadF64($l0 + 4896);
$t22 = namespace\__loadI64($l0 + 4656);
$l10 = (F841::run(($l5 + 248) & 0xFFFFFFFF, ($t19 - $l11) - ((($l10 > (0.0))) ? ($l10 + ($t21 * (namespace\__u64tof($t22)))) : (0.0))));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B93; }
$t25 = namespace\f440($l0);
if (((((int)((($l11 + $l10) > ($t25 + (0.02))))) === 0))) { goto B93; }
if ((((namespace\__loadI64($l0 + 4968)) !== 0))) { goto B106; }
if (((namespace\__loadI328U($l0 + 3494)))) { goto B93; }
if (((namespace\__loadI328U($l0 + 5038)) & 1)) { goto B93; }
B106:
if (((F1188::run($l0, ($l5 + 248) & 0xFFFFFFFF)) & 1)) { goto B93; }
$t35 = F1189::run($l0, ($l5 + 248) & 0xFFFFFFFF, 0, 0, 0, $l2, $l3, $l4);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B86; }
B93:
$l10 = (namespace\__loadF64($l5 + 272));
$t39 = namespace\__loadF64($l0 + 4896);
$l15 = $l10 + $t39;
$t40 = namespace\f440($l0);
if (((((int)((($l11 + $l10) > ($t40 + (0.02))))) === 0))) { goto B70; }
if (((((F846::run(($l5 + 248) & 0xFFFFFFFF)) & 1) === 0))) { goto B70; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, 112);
F1192::run($l0, ($l5 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
goto B69;
B87:
$l4 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
goto B85;
B86:
$l4 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
B85:
$t44 = namespace\__loadI32($l5 + 280);
$t45 = namespace\__loadI64($l5 + 288);
$t46 = namespace\__loadI64($l5 + 296);
namespace\f442($t44, $t45, $t46);
B71:
$l7 = (namespace\__loadI64(0 + 1299352));
$l16 = $l7 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1)))) | ($l7 & -4294967296));
if ((($l14 === 0))) { goto B153; }
if ((($l9 === 0))) { goto B153; }
$l7 = (\is_int($v64 = $l8 - $l4) ? $v64 : namespace\__sub64($l8, $l4));
$l0 = (int)((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)));
$l8 = 0;
$l7 = ($l0) ? 0 : $l7;
$l0 = ((((namespace\__mul32((($l4 & 0xFFFFFFFF)), 112)) + $l14) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B153; }
$t51 = namespace\__loadI32($l0);
$t52 = namespace\__loadI64($l0 + 8);
$t53 = namespace\__loadI64($l0 + 16);
namespace\f442($t51, $t52, $t53);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l0 = ($l0 + 112) & 0xFFFFFFFF;
continue 1;
}
B153:
namespace\f150($l14, $l8, $l9);
namespace\__storeI6432(0 + 1299352, $l16);
$__bloodpdfEngineG0 = ($l5 + 400) & 0xFFFFFFFF;
return;
B70:
$t54 = namespace\__loadI328U($l0 + 5037);
$t55 = namespace\__loadI64($l0 + 4968);
$t56 = namespace\__loadI328U($l0 + 5036);
$t57 = namespace\__loadF64($l0 + 4904);
F806::run($l0, ($l5 + 248) & 0xFFFFFFFF, $t54, $t55, $t56, $t57);
$l6 = (namespace\__loadI32($l0 + 3448));
$t59 = F611::run($l0);
$t60 = namespace\__loadF64($l0 + 4864);
$t61 = F443::run($l0);
$t62 = namespace\__loadF64($l0 + 3368);
$t63 = namespace\__loadF64($l5 + 256);
F612::run(($l5 + 248) & 0xFFFFFFFF, $t59 + $t60, ($t61 + $t62) - $t63, $l13, $l12);
F613::run($l0, ($l5 + 248) & 0xFFFFFFFF, $l6);
F614::run($l0, $l6, ($l5 + 248) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3494, 0);
$t64 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l15 + $t64);
if (((((int)(($l10 > (0.0)))) === 0))) { goto B69; }
$t66 = namespace\__loadI64($l0 + 4968);
$l16 = (\is_int($v64 = $t66 + 1) ? $v64 : namespace\__add64($t66, 1));
if ((($l16 === 0))) { goto B66; }
namespace\__storeI64($l0 + 4968, $l16);
B69:
$t68 = namespace\__loadF64($l0 + 5000);
namespace\__storeF64($l0 + 5000, $l15 + $t68);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B66:
namespace\f45(1533713729, 214);
namespace\__trap();
B15:
namespace\f48(1533713729, 1);
namespace\__trap();
}
}
