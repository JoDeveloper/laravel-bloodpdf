<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1475 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l11 = ($__bloodpdfEngineG0 - 1168) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32(0 + 1299592));
$l13 = (namespace\__loadI64(0 + 1298000));
F57::run(($l11 + 224) & 0xFFFFFFFF, (int)(($l12 === 0)), $l13);
$l14 = (namespace\__loadI64(0 + 1299360));
namespace\__storeI64($l11 + 216, $l14);
if ((($l14 === 0))) { goto B19; }
namespace\__storeI64(0 + 1299360, 0);
B19:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B37; }
$l14 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l14) ? $v64 : namespace\__add64($l1, $l14))), 4294967296))) { goto B37; }
if (($l1)) { goto B43; }
if (($l2)) { goto B36; }
B43:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B35; }
$l15 = $l4;
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + $l15) ? $v64 : namespace\__add64($l3, $l15))), 4294967296))) { goto B35; }
if (($l3)) { goto B54; }
if (($l4)) { goto B34; }
B54:
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < namespace\__s32(0)))) { goto B33; }
$l16 = $l6;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + $l16) ? $v64 : namespace\__add64($l5, $l16))), 4294967296))) { goto B33; }
if (($l5)) { goto B65; }
if (($l6)) { goto B32; }
B65:
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(0)))) { goto B31; }
$l17 = $l8;
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + $l17) ? $v64 : namespace\__add64($l7, $l17))), 4294967296))) { goto B31; }
if (($l7)) { goto B76; }
if (($l8)) { goto B30; }
B76:
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < namespace\__s32(0)))) { goto B29; }
$l18 = $l10;
if ((!namespace\__ltu64(((\is_int($v64 = $l9 + $l18) ? $v64 : namespace\__add64($l9, $l18))), 4294967296))) { goto B29; }
if (($l9)) { goto B87; }
if (($l10)) { goto B28; }
B87:
F167::run(($l11 + 776) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
if ((((namespace\__loadI328U($l11 + 776)) === 0))) { goto B24; }
$l4 = 8;
$l8 = ((($l11 + 776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 440) & 0xFFFFFFFF, $l8, 336);
F706::run(($l11 + 192) & 0xFFFFFFFF, $l1, $l14);
namespace\__storeI64($l11 + 432, (namespace\__loadI64($l11 + 208)));
namespace\__storeI64($l11 + 424, (namespace\__loadI64($l11 + 200)));
namespace\__storeI64($l11 + 416, (namespace\__loadI64($l11 + 192)));
namespace\f65(($l11 + 168) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l11 + 184));
namespace\__storeI64($l11 + 1136, $l19);
namespace\__storeI64($l11 + 1128, (namespace\__loadI64($l11 + 176)));
namespace\__storeI64($l11 + 1120, (namespace\__loadI64($l11 + 168)));
F284::run(($l11 + 144) & 0xFFFFFFFF, ($l11 + 1120) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l11 + 160));
$l20 = (namespace\__loadI64($l11 + 152));
$l6 = (namespace\__loadI32($l11 + 148));
$l1 = (namespace\__loadI32($l11 + 144));
if ((($l19 < 1))) { goto B125; }
namespace\f64(($l11 + 1120) & 0xFFFFFFFF);
B125:
namespace\__storeI32($l11 + 1148, $l6);
namespace\__storeI64($l11 + 1160, $l14);
namespace\__storeI64($l11 + 1152, $l20);
namespace\__storeI32($l11 + 1144, $l1);
$l6 = (int)(($l14 < -6917529027641081856));
$l20 = ($l6) ? (((($l14 >> 56) & 255)) & 31) : $l20;
if ((((8 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B134; }
$l6 = ($l6) ? (($l11 + 1144) & 0xFFFFFFFF) : $l1;
$t38 = ($l20 & 0xFFFFFFFF);
if ($t38 === 0) { goto B166; } elseif ($t38 === 1) { goto B134; } elseif ($t38 === 2) { goto B167; } elseif ($t38 === 3) { goto B141; } elseif ($t38 === 4) { goto B140; } elseif ($t38 === 5) { goto B134; } elseif ($t38 === 6) { goto B168; } elseif ($t38 === 7) { goto B170; } elseif ($t38 === 8) { goto B169; } else { goto B166; }
B170:
$t39 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 1144) & 0xFFFFFFFF) : $l1) + 3) & 0xFFFFFFFF));
$t40 = namespace\__loadI6432U($l6);
$l20 = ($t39 << (32 & 63)) | $t40;
if ((($l20 === 3543595638919160944))) { goto B144; }
if ((($l20 === 7003710266783720560))) { goto B157; }
if ((($l20 === 7003991741760431216))) { goto B148; }
if ((($l20 === 7075767860821648496))) { goto B165; }
if ((($l20 === 7076049335798359152))) { goto B153; }
if ((($l20 === 8444862147542279280))) { goto B161; }
if ((($l20 !== 8445143622518989936))) { goto B134; }
$l4 = 5;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B169:
$l20 = (namespace\__loadI64($l6));
if ((($l20 === 3543595637744755824))) { goto B143; }
if ((($l20 === 7003710265944859760))) { goto B156; }
if ((($l20 === 7003991740921570416))) { goto B147; }
if ((($l20 === 7075767859982787696))) { goto B164; }
if ((($l20 === 7076049334959498352))) { goto B152; }
if ((($l20 === 8444862146703418480))) { goto B160; }
if ((($l20 !== 8445143621680129136))) { goto B134; }
$l4 = 5;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B168:
$t58 = namespace\__loadI6432U(((((($l14 < -6917529027641081856)) ? (($l11 + 1144) & 0xFFFFFFFF) : $l1) + 2) & 0xFFFFFFFF));
$t59 = namespace\__loadI6432U($l6);
$l20 = ($t58 << (32 & 63)) | $t59;
if ((($l20 === 3558254263516161136))) { goto B142; }
if ((($l20 === 7003767462863201392))) { goto B155; }
if ((($l20 === 7004048937839912048))) { goto B146; }
if ((($l20 === 7075825056901129328))) { goto B163; }
if ((($l20 === 7076106531877839984))) { goto B151; }
if ((($l20 === 8444919343621760112))) { goto B159; }
if ((($l20 !== 8445200818598470768))) { goto B134; }
$l4 = 5;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B167:
$l4 = 8;
$t68 = namespace\__loadI328U(((((($l14 < -6917529027641081856)) ? (($l11 + 1144) & 0xFFFFFFFF) : $l1) + 1) & 0xFFFFFFFF));
$t69 = namespace\__loadI328U($l6);
$l1 = ((($t68 << (8 & 31)) & 0xFFFFFFFF) | $t69) & 65535;
$t70 = ($l1 + 4294942414) & 0xFFFFFFFF;
if ($t70 === 0) { goto B154; } elseif ($t70 === 1) { goto B145; } else { goto B240; }
B240:
$t71 = ($l1 + 4294942158) & 0xFFFFFFFF;
if ($t71 === 0) { goto B162; } elseif ($t71 === 1) { goto B150; } else { goto B247; }
B247:
$t72 = ($l1 + 4294937294) & 0xFFFFFFFF;
if ($t72 === 0) { goto B158; } elseif ($t72 === 1) { goto B149; } else { goto B134; }
B166:
$l4 = 0;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B165:
$l4 = 1;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B164:
$l4 = 1;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B163:
$l4 = 1;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B162:
$l4 = 1;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B161:
$l4 = 2;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B160:
$l4 = 2;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B159:
$l4 = 2;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B158:
$l4 = 2;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B157:
$l4 = 3;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B156:
$l4 = 3;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B155:
$l4 = 3;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B154:
$l4 = 3;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B153:
$l4 = 4;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B152:
$l4 = 4;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B151:
$l4 = 4;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B150:
$l4 = 4;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B149:
$l4 = 5;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B148:
$l4 = 6;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B147:
$l4 = 6;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B146:
$l4 = 6;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B145:
$l4 = 6;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B144:
$l4 = 7;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B143:
$l4 = 7;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B142:
$l4 = 7;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B141:
$l1 = (($l14 < -6917529027641081856)) ? (($l11 + 1144) & 0xFFFFFFFF) : $l1;
$t98 = namespace\__loadI648U((($l1 + 1) & 0xFFFFFFFF));
$t99 = namespace\__loadI648U($l6);
$t100 = namespace\__loadI648U((($l1 + 2) & 0xFFFFFFFF));
if (((((($t98 << (8 & 63)) | $t99) | ($t100 << (16 & 63))) !== 3236213))) { goto B134; }
$l4 = 7;
if ((($l14 >= 1))) { goto B26; }
goto B25;
B140:
if ((((namespace\__loadI32($l6)) === 1701736302))) { goto B27; }
$l4 = ((namespace\f21($l6, 1089201, 4))) ? 8 : 7;
B134:
if ((($l14 < 1))) { goto B25; }
goto B26;
B37:
F51::run(1012643120, 4294967295);
namespace\__trap();
B36:
F51::run(1012643120, 4294967295);
namespace\__trap();
B35:
F51::run(1012643120, 4294967295);
namespace\__trap();
B34:
F51::run(1012643120, 4294967295);
namespace\__trap();
B33:
F51::run(1012643120, 4294967295);
namespace\__trap();
B32:
F51::run(1012643120, 4294967295);
namespace\__trap();
B31:
F51::run(1012643120, 4294967295);
namespace\__trap();
B30:
F51::run(1012643120, 4294967295);
namespace\__trap();
B29:
F51::run(1012643120, 4294967295);
namespace\__trap();
B28:
F51::run(1012643120, 4294967295);
namespace\__trap();
B27:
$l4 = 0;
if ((($l14 < 1))) { goto B25; }
B26:
namespace\f64(($l11 + 1144) & 0xFFFFFFFF);
B25:
if ((((namespace\__loadI64($l11 + 432)) < 1))) { goto B436; }
namespace\f64(($l11 + 416) & 0xFFFFFFFF);
B436:
if ((($l4 === 8))) { goto B442; }
namespace\__storeI328($l11 + 737, $l4);
F706::run(($l11 + 120) & 0xFFFFFFFF, $l3, $l15);
$l14 = (namespace\__loadI64($l11 + 136));
namespace\__storeI64($l11 + 408, $l14);
namespace\__storeI64($l11 + 400, (namespace\__loadI64($l11 + 128)));
namespace\__storeI64($l11 + 392, (namespace\__loadI64($l11 + 120)));
namespace\f65(($l11 + 96) & 0xFFFFFFFF, ($l11 + 392) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l11 + 112));
namespace\__storeI64($l11 + 1160, $l20);
namespace\__storeI64($l11 + 1152, (namespace\__loadI64($l11 + 104)));
namespace\__storeI64($l11 + 1144, (namespace\__loadI64($l11 + 96)));
if ((($l14 < 1))) { goto B462; }
namespace\f64(($l11 + 392) & 0xFFFFFFFF);
B462:
$l14 = (namespace\__loadI64($l11 + 1160));
namespace\__storeI64($l11 + 360, $l14);
namespace\__storeI64($l11 + 352, (namespace\__loadI64($l11 + 1152)));
namespace\__storeI64($l11 + 344, (namespace\__loadI64($l11 + 1144)));
if ((($l14 > 0))) { goto B475; }
if ((($l14 !== -5764607523034234880))) { goto B474; }
B475:
namespace\f115(($l11 + 344) & 0xFFFFFFFF);
B474:
if ((($l20 < 1))) { goto B483; }
namespace\f64(($l11 + 1144) & 0xFFFFFFFF);
B483:
$l1 = ($l11 + 488) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l11 + 504)) < 1))) { goto B489; }
namespace\f64($l1);
B489:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l11 + 352)));
namespace\__storeI64($l1, (namespace\__loadI64($l11 + 344)));
F706::run(($l11 + 72) & 0xFFFFFFFF, $l5, $l16);
$l14 = (namespace\__loadI64($l11 + 88));
$l20 = (namespace\__loadI64($l11 + 80));
$l1 = (namespace\__loadI32($l11 + 76));
$l2 = (namespace\__loadI32($l11 + 72));
if ((((namespace\__loadI64($l11 + 576)) < 1))) { goto B510; }
namespace\f64(($l11 + 560) & 0xFFFFFFFF);
B510:
namespace\__storeI64($l11 + 576, $l14);
namespace\__storeI64($l11 + 568, $l20);
namespace\__storeI32($l11 + 564, $l1);
namespace\__storeI32($l11 + 560, $l2);
F706::run(($l11 + 48) & 0xFFFFFFFF, $l7, $l17);
$l14 = (namespace\__loadI64($l11 + 64));
$l20 = (namespace\__loadI64($l11 + 56));
$l1 = (namespace\__loadI32($l11 + 52));
$l2 = (namespace\__loadI32($l11 + 48));
if ((((namespace\__loadI64($l11 + 600)) < 1))) { goto B529; }
namespace\f64(($l11 + 584) & 0xFFFFFFFF);
B529:
namespace\__storeI64($l11 + 600, $l14);
namespace\__storeI64($l11 + 592, $l20);
namespace\__storeI32($l11 + 588, $l1);
namespace\__storeI32($l11 + 584, $l2);
F706::run(($l11 + 24) & 0xFFFFFFFF, $l9, $l18);
$l14 = (namespace\__loadI64($l11 + 40));
namespace\__storeI64($l11 + 384, $l14);
namespace\__storeI64($l11 + 376, (namespace\__loadI64($l11 + 32)));
namespace\__storeI64($l11 + 368, (namespace\__loadI64($l11 + 24)));
namespace\f65($l11, ($l11 + 368) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 1136, $l20);
namespace\__storeI64($l11 + 1128, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l11 + 1120, (namespace\__loadI64($l11)));
if ((($l14 < 1))) { goto B555; }
namespace\f64(($l11 + 368) & 0xFFFFFFFF);
B555:
$l14 = (namespace\__loadI64($l11 + 1136));
namespace\__storeI64($l11 + 336, $l14);
namespace\__storeI64($l11 + 328, (namespace\__loadI64($l11 + 1128)));
namespace\__storeI64($l11 + 320, (namespace\__loadI64($l11 + 1120)));
if ((($l14 > 0))) { goto B568; }
if ((($l14 !== -5764607523034234880))) { goto B567; }
B568:
namespace\f115(($l11 + 320) & 0xFFFFFFFF);
B567:
if ((($l20 < 1))) { goto B576; }
namespace\f64(($l11 + 1120) & 0xFFFFFFFF);
B576:
$l1 = ($l11 + 464) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l11 + 480)) < 1))) { goto B582; }
namespace\f64($l1);
B582:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l11 + 336)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l11 + 328)));
namespace\__storeI64($l1, (namespace\__loadI64($l11 + 320)));
F172::run($l0, ($l11 + 440) & 0xFFFFFFFF);
$l2 = 0;
goto B24;
B442:
F173::run($l8);
B24:
if ((((namespace\__loadI32(0 + 1299592)) === 0))) { goto B600; }
if (((namespace\__loadI32(0 + 1297992)))) { goto B605; }
namespace\__storeI64(0 + 1298000, $l13);
goto B604;
B605:
F55::run($l13);
B604:
if (($l12)) { goto B600; }
F56::run();
B600:
F58::run(($l11 + 224) & 0xFFFFFFFF);
$t164 = namespace\__loadI64(0 + 1299360);
$l14 = (namespace\__loadI64($l11 + 216));
if ((($t164 === $l14))) { goto B619; }
namespace\__storeI64(0 + 1299360, $l14);
B619:
$__bloodpdfEngineG0 = ($l11 + 1168) & 0xFFFFFFFF;
return $l2;
}
}
