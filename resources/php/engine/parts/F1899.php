<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1899 {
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
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1897::run(($l2 + 248) & 0xFFFFFFFF, $l0, $l1, 1225296);
if ((((namespace\__loadI328U($l2 + 248)) === 0))) { goto B15; }
namespace\__storeI64($l2 + 296, (namespace\__loadI64($l2 + 272)));
namespace\__storeI64($l2 + 288, (namespace\__loadI64($l2 + 264)));
namespace\__storeI64($l2 + 280, (namespace\__loadI64($l2 + 256)));
namespace\f65(($l2 + 48) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 160, $l3);
$l4 = (namespace\__loadI64($l2 + 56));
namespace\__storeI64($l2 + 152, $l4);
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 48)));
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l3 < 1))) { goto B35; }
namespace\f64(($l2 + 144) & 0xFFFFFFFF);
B35:
if (((((int)(($l4 === 0))) === 0))) { goto B40; }
$l5 = 0;
if ((((namespace\__loadI64($l2 + 296)) < 1))) { goto B14; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
goto B14;
B40:
namespace\f931(($l2 + 96) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 296)) < 1))) { goto B51; }
namespace\f64(($l2 + 280) & 0xFFFFFFFF);
B51:
$l6 = (namespace\__loadI32($l2 + 96));
$l5 = ($l6 + 4294967272) & 0xFFFFFFFF;
$l3 = -1;
$l7 = (namespace\__loadI64($l2 + 112));
$l4 = (namespace\__loadI64($l2 + 104));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if ((($l4 === $l3))) { goto B65; }
$l5 = ($l5 + 24) & 0xFFFFFFFF;
if (((namespace\f386(1225368, $l5)) & 1)) { continue 1; }
break;
}
namespace\f346($l6, $l4, $l7);
$l5 = 0;
goto B14;
B65:
namespace\f346($l6, $l4, $l7);
B15:
F1897::run(($l2 + 216) & 0xFFFFFFFF, $l0, $l1, 1225176);
if ((((namespace\__loadI328U($l2 + 216)) === 0))) { goto B84; }
namespace\__storeI64($l2 + 208, (namespace\__loadI64($l2 + 240)));
namespace\__storeI64($l2 + 200, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l2 + 192, (namespace\__loadI64($l2 + 224)));
F1236::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 208)) < 1))) { goto B95; }
namespace\f64(($l2 + 192) & 0xFFFFFFFF);
B95:
$l7 = -1;
$l8 = (namespace\__loadI64($l2 + 88));
$l9 = (namespace\__loadI64($l2 + 80));
$l6 = (namespace\__loadI32($l2 + 72));
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l9 === $l7))) { goto B109; }
namespace\f65(($l2 + 24) & 0xFFFFFFFF, $l5);
$l10 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 136, $l10);
namespace\__storeI64($l2 + 128, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 120, (namespace\__loadI64($l2 + 24)));
F1742::run($l2, ($l2 + 120) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI32($l2));
if ((($l10 < 1))) { goto B130; }
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
B130:
namespace\__storeI32($l2 + 172, 0);
namespace\__storeI32($l2 + 168, $l1);
namespace\__storeI64($l2 + 184, $l3);
namespace\__storeI64($l2 + 176, $l4);
$l0 = (int)(($l3 < -6917529027641081856));
if ((((($l0) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 2))) { goto B140; }
if ((((namespace\__loadI3216U((($l0) ? (($l2 + 168) & 0xFFFFFFFF) : $l1))) !== 28261))) { goto B140; }
if ((($l3 < 1))) { goto B139; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
goto B139;
B140:
$l1 = (namespace\f66(($l2 + 168) & 0xFFFFFFFF, 1225392));
if ((($l3 < 1))) { goto B154; }
namespace\f64(($l2 + 168) & 0xFFFFFFFF);
B154:
$l5 = ($l5 + 24) & 0xFFFFFFFF;
if (((($l1 & 1) === 0))) { continue 1; }
B139:
break;
}
namespace\f346($l6, $l9, $l8);
goto B84;
B109:
namespace\f346($l6, $l9, $l8);
$l5 = 0;
goto B14;
B84:
$l5 = 1;
B14:
$__bloodpdfEngineG0 = ($l2 + 304) & 0xFFFFFFFF;
return $l5;
}
}
