<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1341 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l14 = 0;
$l15 = 0.0;
$l4 = ($l2 + 22) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1 + 784));
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l4 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l14;
if ((($l3 === $l8))) { goto B19; }
$l14 = ($l2 + 28) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((namespace\__loadI328U($l2)))) { continue 1; }
break;
}
$l2 = ($l2 + 4294967274) & 0xFFFFFFFF;
if (($l7 & 1)) { goto B34; }
$l14 = (namespace\__loadI3216U($l2 + 20));
goto B33;
B34:
if (((namespace\__s32((namespace\__s8_32($l10 & 255))) > namespace\__s32(4294967295)))) { goto B42; }
$t7 = namespace\__loadI328S($l2 + 27);
if (((($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) > namespace\__s32(4294967295)))) { goto B42; }
if (((F1320::run($l9)) & 1)) { goto B48; }
if (((((F1320::run((namespace\__loadI32($l2)))) & 1) === 0))) { goto B42; }
B48:
$l14 = (namespace\__loadI3216U($l2 + 20));
$l15 = (F1310::run($l1, $l14, $l11));
goto B41;
B42:
$l14 = (namespace\__loadI3216U($l2 + 20));
$l15 = (F1310::run($l1, $l11, $l14));
B41:
$l6 = $l6 + $l15;
B33:
$l7 = (F1307::run($l1, $l14));
$l12 = (($l12 & 65535) + 1) & 0xFFFFFFFF;
if (((($l12 & 65535) !== $l12))) { goto B15; }
$l13 = $l13 + ((float)($l7 & 65535));
$l9 = (namespace\__loadI32($l2));
$l10 = (namespace\__loadI328U($l2 + 27));
$l7 = $l5;
$l11 = $l14;
continue 1;
B19:
break;
}
namespace\__storeI3216($l0 + 16, $l12);
namespace\__storeF64($l0 + 8, $l6);
namespace\__storeF64($l0, $l13);
return;
B15:
namespace\f45(1836181383, 91);
namespace\__trap();
}
}
