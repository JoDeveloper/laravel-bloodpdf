<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1137 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 248);
namespace\f65(($l5 + 48) & 0xFFFFFFFF, $l1);
$l6 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 240, $l6);
namespace\__storeI64($l5 + 232, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l5 + 224, (namespace\__loadI64($l5 + 48)));
F284::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 88, $l7);
$l8 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 80, $l8);
namespace\__storeI32($l5 + 76, (namespace\__loadI32($l5 + 28)));
$l9 = (namespace\__loadI32($l5 + 24));
namespace\__storeI32($l5 + 72, $l9);
$l1 = 0;
$l10 = (int)(($l7 < -6917529027641081856));
if ((((($l10) ? (((($l7 >> 56) & 255)) & 31) : $l8) !== 4))) { goto B50; }
$l1 = (int)(((namespace\f21(($l10) ? (($l5 + 72) & 0xFFFFFFFF) : $l9, 1058549, 4)) === 0));
B50:
if ((($l7 < 1))) { goto B57; }
namespace\f64(($l5 + 72) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 240));
B57:
if (($l1)) { goto B66; }
$t12 = namespace\__loadI64($l5 + 232);
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t12) !== 0))) { goto B65; }
B66:
if ((($l6 < 1))) { goto B73; }
namespace\f64(($l5 + 224) & 0xFFFFFFFF);
B73:
namespace\__zero24($l0);
goto B64;
B65:
F1062::run(($l5 + 200) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l5 + 240)) < 1))) { goto B84; }
namespace\f64(($l5 + 224) & 0xFFFFFFFF);
B84:
$l11 = 0;
$l12 = (namespace\__loadI64($l5 + 216));
$l13 = (namespace\__loadI64($l5 + 208));
$l14 = (namespace\__loadI32($l5 + 200));
$l15 = $l4 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l13))) { goto B101; }
namespace\f968(($l5 + 176) & 0xFFFFFFFF, ($l14 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l6 = 0;
namespace\__zero24($l5 + 152);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l16 = 0;
$l17 = (namespace\__loadI64($l5 + 192));
$l18 = (namespace\__loadI64($l5 + 184));
$l19 = (namespace\__loadI32($l5 + 176));
$l20 = 0;
$l21 = $l2;
goto B100;
B101:
namespace\f315($l14, $l13, $l12);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 264)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 256)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 248)));
goto B64;
B100:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l19 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l6))) { goto B138; }
F284::run($l5, $l1);
$l7 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 144, $l7);
$l8 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 136, $l8);
namespace\__storeI32($l5 + 132, (namespace\__loadI32($l5 + 4)));
$l10 = (namespace\__loadI32($l5));
namespace\__storeI32($l5 + 128, $l10);
$l9 = 0;
$l22 = (int)(($l7 < -6917529027641081856));
if ((((($l22) ? (((($l7 >> 56) & 255)) & 31) : $l8) !== 5))) { goto B154; }
$l9 = (int)(((namespace\f21(($l22) ? (($l5 + 128) & 0xFFFFFFFF) : $l10, 1052022, 5)) === 0));
B154:
if ((($l7 < 1))) { goto B161; }
namespace\f64(($l5 + 128) & 0xFFFFFFFF);
B161:
if ((($l9 === 0))) { goto B137; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l20 = 1;
continue 2;
B138:
namespace\f315($l19, $l18, $l17);
$l7 = (namespace\__loadI64($l5 + 160));
if ((($l15 === 0))) { goto B134; }
if ((((($l20 | ((int)(((3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))) & 1) === 0))) { goto B134; }
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B179; }
namespace\f80((namespace\__loadI6432U($l5 + 152)));
B179:
namespace\f315($l14, $l13, $l12);
if ((((namespace\__loadI64($l5 + 264)) === 0))) { goto B187; }
namespace\f80((namespace\__loadI6432U($l5 + 248)));
B187:
namespace\__zero24($l0);
goto B64;
B137:
F927::run(($l5 + 96) & 0xFFFFFFFF, $l1, $l3);
if ((((namespace\__loadI328U($l5 + 96)) !== 1))) { goto B202; }
if ((((namespace\__loadI328U($l5 + 120)) !== 1))) { goto B206; }
$l23 = (namespace\__loadF64($l5 + 104));
namespace\__storeF64((namespace\f69(($l5 + 152) & 0xFFFFFFFF, 8, 2422920717)), $l23);
goto B201;
B206:
if ((($l15 === 0))) { goto B201; }
namespace\f315($l19, $l18, $l17);
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B219; }
namespace\f80((namespace\__loadI6432U($l5 + 152)));
B219:
namespace\f315($l14, $l13, $l12);
if ((((namespace\__loadI64($l5 + 264)) === 0))) { goto B227; }
namespace\f80((namespace\__loadI6432U($l5 + 248)));
B227:
namespace\__zero24($l0);
goto B64;
B202:
$l7 = (F1135::run($l1, $l2));
if (((($l7 & 255) === 1))) { goto B133; }
if (($l15)) { goto B200; }
B201:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
B200:
break;
}
namespace\f315($l19, $l18, $l17);
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B253; }
namespace\f80((namespace\__loadI6432U($l5 + 152)));
B253:
namespace\f315($l14, $l13, $l12);
if ((((namespace\__loadI64($l5 + 264)) === 0))) { goto B261; }
namespace\f80((namespace\__loadI6432U($l5 + 248)));
B261:
namespace\__zero24($l0);
goto B64;
B134:
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B275; }
$l23 = 0.0;
$l1 = (namespace\__loadI32($l5 + 152));
if ((($l7 !== 2))) { goto B274; }
$l24 = 0.0;
goto B273;
B275:
if ((((namespace\__loadI64($l5 + 168)) === 0))) { continue 2; }
namespace\f80((namespace\__loadI6432U($l5 + 152)));
continue 2;
B274:
$l24 = (namespace\__loadF64((($l1 + 16) & 0xFFFFFFFF)));
if (((($l7 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B273; }
$l23 = (namespace\__loadF64((($l1 + 24) & 0xFFFFFFFF)));
B273:
$l25 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64($l1));
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B304; }
namespace\f80($l1);
B304:
$l1 = (namespace\f69(($l5 + 248) & 0xFFFFFFFF, 40, 2422920717));
namespace\__storeI328($l1 + 36, $l20 & 1);
namespace\__storeI32($l1 + 32, $l21);
namespace\__storeF64($l1 + 24, $l23);
namespace\__storeF64($l1 + 16, $l24);
namespace\__storeF64($l1 + 8, $l25);
namespace\__storeF64($l1, $l26);
continue 2;
B133:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l1 = $l4 & $l16;
$l16 = 1;
$l21 = (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if (((($l1 & 1) === 0))) { continue 1; }
break;
}
break;
}
namespace\f315($l19, $l18, $l17);
if ((((namespace\__loadI64($l5 + 168)) === 0))) { goto B331; }
namespace\f80((namespace\__loadI6432U($l5 + 152)));
B331:
namespace\f315($l14, $l13, $l12);
if ((((namespace\__loadI64($l5 + 264)) === 0))) { goto B339; }
namespace\f80((namespace\__loadI6432U($l5 + 248)));
B339:
namespace\__zero24($l0);
B64:
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
}
}
