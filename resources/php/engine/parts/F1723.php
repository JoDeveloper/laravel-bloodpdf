<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1723 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l9 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((($l8 > 255))) { goto B12; }
$l10 = (namespace\__loadI64($l1 + 8));
if (((((int)(($l10 === 0))) === 0))) { goto B11; }
B12:
$t3 = namespace\__loadI32($l1);
$t4 = namespace\__loadI64($l1 + 8);
$t5 = namespace\__loadI64($l1 + 16);
namespace\f150($t3, $t4, $t5);
goto B10;
B11:
$l11 = (namespace\__loadI32($l1));
if (((F1724::run($l11, $l10, $l2, $l4, $l5, 0)) & 1)) { goto B26; }
namespace\__zero24($l9 + 104);
namespace\__storeI64($l9 + 136, 0);
namespace\__storeI64($l9 + 128, -4436860832214679552);
namespace\__storeI64($l9 + 144, 0);
namespace\__storeI32($l9 + 152, 0);
$l11 = (F1725::run($l11, $l10, $l2, $l4, $l5, $l6, $l7, ($l9 + 104) & 0xFFFFFFFF, 0));
$t10 = namespace\__loadI32($l9 + 104);
$t11 = namespace\__loadI64($l9 + 120);
F1726::run($t10, $t11);
if (($l11 & 1)) { goto B26; }
F1727::run($l0, $l1, $l8);
goto B10;
B26:
namespace\__zero24($l9 + 912);
namespace\__storeI64($l9 + 888, 0);
namespace\__storeI64($l9 + 896, 0);
namespace\__storeI64($l9 + 904, 0);
namespace\__storeI64($l9 + 864, 0);
namespace\__storeI64($l9 + 872, 0);
namespace\__storeI64($l9 + 880, 0);
namespace\__storeI64($l9 + 840, 0);
namespace\__storeI64($l9 + 848, 0);
namespace\__storeI64($l9 + 856, 0);
namespace\__storeI64($l9 + 816, 0);
namespace\__storeI64($l9 + 824, 0);
namespace\__storeI64($l9 + 832, 0);
F1728::run(($l9 + 792) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l9 + 912) & 0xFFFFFFFF, ($l9 + 888) & 0xFFFFFFFF, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 840) & 0xFFFFFFFF, ($l9 + 816) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l9 + 928)) === 0))) { goto B65; }
namespace\f80((namespace\__loadI6432U($l9 + 912)));
B65:
namespace\__zero24($l9 + 768);
$l10 = (namespace\__loadI64($l9 + 872));
if ((($l10 !== 0))) { goto B77; }
namespace\__storeI64($l9 + 48, 0);
namespace\__storeI64($l9 + 56, 0);
namespace\__storeI64($l9 + 64, 0);
namespace\__storeI64($l9 + 80, 0);
namespace\__storeI64($l9 + 72, -4436860832214679552);
namespace\__storeI64($l9 + 88, 0);
namespace\__storeI32($l9 + 96, 0);
$t18 = namespace\__loadI32($l9 + 792);
$l12 = (namespace\__loadI64($l9 + 800));
$l1 = (F1725::run((($l12 === 0)) ? 1299584 : $t18, $l12, $l2, $l4, $l5, $l6, $l7, ($l9 + 48) & 0xFFFFFFFF, 0));
$t21 = namespace\__loadI32($l9 + 48);
$t22 = namespace\__loadI64($l9 + 64);
F1726::run($t21, $t22);
if (($l1 & 1)) { goto B77; }
$l3 = (int)(((namespace\__loadI64($l9 + 896)) === 0));
goto B76;
B77:
namespace\__zero24($l9 + 744);
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l9 + 792)));
namespace\__storeI64($l9 + 32, (namespace\__loadI64($l9 + 800)));
namespace\__storeI64($l9 + 40, (namespace\__loadI64($l9 + 808)));
F1729::run(($l9 + 792) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF, (int)(($l10 !== 0)), $l2, $l3, $l4, $l5, ($l9 + 744) & 0xFFFFFFFF, ($l9 + 768) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l9 + 760)) === 0))) { goto B113; }
namespace\f80((namespace\__loadI6432U($l9 + 744)));
B113:
$l3 = (int)(((namespace\__loadI64($l9 + 896)) === 0));
if ((($l10 === 0))) { goto B76; }
$l7 = 1;
$l12 = (namespace\__loadI64($l9 + 848));
goto B75;
B76:
$t34 = namespace\__loadI64($l9 + 776);
$l12 = (namespace\__loadI64($l9 + 848));
if (((($t34 | $l12) === 0))) { goto B129; }
$l7 = 1;
goto B75;
B129:
$l7 = (int)(((namespace\__loadI64($l9 + 824)) !== 0));
$l12 = 0;
B75:
F1730::run($l0, ($l9 + 816) & 0xFFFFFFFF, $l8);
if ((($l12 === 0))) { goto B146; }
F251::run(($l9 + 8) & 0xFFFFFFFF, 192, $l12, 2317311703);
$l10 = 0;
namespace\__storeI64($l9 + 728, 0);
namespace\__storeI32($l9 + 724, 0);
namespace\__storeI64($l9 + 736, (namespace\__loadI64($l9 + 16)));
namespace\__storeI6432($l9 + 720, (namespace\__loadI64($l9 + 8)));
$l13 = (namespace\__loadI64($l9 + 856));
$l5 = $l12;
$l2 = (namespace\__loadI32($l9 + 840));
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B163; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 536) & 0xFFFFFFFF, $l1, 184);
$l4 = (F1649::run(($l9 + 720) & 0xFFFFFFFF, 192, 2317311703));
namespace\__storeI328($l4, 1);
namespace\__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l9 + 536) & 0xFFFFFFFF, 184);
$t45 = namespace\__loadI64($l9 + 728);
$l10 = (\is_int($v64 = $t45 + 1) ? $v64 : namespace\__add64($t45, 1));
namespace\__storeI64($l9 + 728, $l10);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 184) & 0xFFFFFFFF;
continue 1;
}
B163:
$l5 = (namespace\__loadI64(0 + 1299352));
$l14 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l5 & -4294967296));
F1731::run($l2, ($l2) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
namespace\__storeI6432(0 + 1299352, $l5);
$l5 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l1 = ((namespace\__mul32((($l12 & 0xFFFFFFFF)), 192)) + 4294967104) & 0xFFFFFFFF;
$l11 = ($l9 + 168) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l9 + 720));
$l12 = (namespace\__loadI64($l9 + 736));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === -1))) { goto B145; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B144; }
if ((($l12 !== 0))) { goto B200; }
namespace\__store24($l9 + 936, 0, $l10, $l6);
F1732::run(($l9 + 936) & 0xFFFFFFFF, $l10, $l10, 2317311703);
$l12 = (namespace\__loadI64($l9 + 952));
$l10 = (namespace\__loadI64($l9 + 944));
$l6 = (namespace\__loadI32($l9 + 936));
B200:
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l4));
namespace\__copy($__bloodpdfEngineM, ($l9 + 161) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 191);
namespace\__storeI328($l4, 0);
if ((($l2 === 0))) { goto B220; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l11, 184);
if ((((namespace\__loadI328U($l9 + 458)) !== 11))) { goto B224; }
F1733::run($l0);
B224:
F1734::run($l0, ($l9 + 352) & 0xFFFFFFFF, $l8);
B220:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 4294967104) & 0xFFFFFFFF;
continue 1;
}
B146:
$t59 = namespace\__loadI32($l9 + 840);
$t60 = namespace\__loadI64($l9 + 856);
F1731::run($t59, 0, $t60);
goto B143;
B145:
F1735::run($l6, $l10, $l12);
goto B143;
B144:
namespace\f48(1158655851, 153);
namespace\__trap();
B143:
if ((((namespace\__loadI64($l9 + 776)) === 0))) { goto B249; }
F1736::run($l0, ($l9 + 768) & 0xFFFFFFFF, $l8);
goto B248;
B249:
$t63 = namespace\__loadI32($l9 + 768);
$t64 = namespace\__loadI64($l9 + 784);
F1731::run($t63, 0, $t64);
B248:
if ((((namespace\__loadI64($l9 + 872)) === 0))) { goto B261; }
F1736::run($l0, ($l9 + 864) & 0xFFFFFFFF, $l8);
goto B260;
B261:
$t67 = namespace\__loadI32($l9 + 864);
$t68 = namespace\__loadI64($l9 + 880);
F1731::run($t67, 0, $t68);
B260:
if ((($l7 === 0))) { goto B272; }
F1733::run($l0);
B272:
F1727::run($l0, ($l9 + 792) & 0xFFFFFFFF, $l8);
if (($l3)) { goto B278; }
F1733::run($l0);
F1730::run($l0, ($l9 + 888) & 0xFFFFFFFF, $l8);
goto B10;
B278:
$t71 = namespace\__loadI32($l9 + 888);
$t72 = namespace\__loadI64($l9 + 896);
$t73 = namespace\__loadI64($l9 + 904);
F1737::run($t71, $t72, $t73);
B10:
$__bloodpdfEngineG0 = ($l9 + 960) & 0xFFFFFFFF;
}
}
