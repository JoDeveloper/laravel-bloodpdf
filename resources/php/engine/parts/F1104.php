<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1104 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI328($l4 + 88, 0);
namespace\__storeI328($l4, 0);
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l1 + 8)));
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 128, $l5);
$l6 = (int)(($l3 < (0.0)));
$l7 = ($l6) ? 0 : (\unpack('q', \pack('e', $l3))[1]);
$l8 = ($l6 ^ 1);
$l6 = (namespace\__loadI328U($l2));
if ((($l5 > 0))) { goto B25; }
if ((($l5 !== -5764607523034234880))) { goto B24; }
B25:
namespace\f73(($l4 + 112) & 0xFFFFFFFF);
B24:
$l5 = 0;
namespace\__storeI64($l4 + 216, 0);
namespace\__storeI64($l4 + 168, 0);
namespace\__storeI64($l4 + 144, $l7);
namespace\__storeI64($l4 + 136, $l8);
namespace\__storeI64($l4 + 224, 0);
namespace\__storeF64($l4 + 208, (namespace\__loadF64($l1 + 56)));
namespace\__storeF64($l4 + 200, (namespace\__loadF64($l1 + 48)));
namespace\__storeF64($l4 + 192, (namespace\__loadF64($l1 + 40)));
namespace\__storeF64($l4 + 184, (namespace\__loadF64($l1 + 32)));
namespace\__storeF64($l4 + 176, (namespace\__loadF64($l1 + 24)));
$l3 = (namespace\__loadF64($l1 + 64));
namespace\__storeF64($l4 + 240, (namespace\__loadF64($l1 + 72)));
namespace\__storeF64($l4 + 232, $l3);
namespace\__storeI64($l4 + 248, 0);
namespace\__storeI64($l4 + 256, 0);
namespace\__storeI328($l4 + 268, $l6 ^ 1);
namespace\__storeI32($l4 + 264, 0);
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l2)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l2 + 8)));
namespace\__copy($__bloodpdfEngineM, ($l4 + 304) & 0xFFFFFFFF, $l4, 272);
F1002::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l4 + 272)) !== 1))) { goto B66; }
$l3 = (namespace\__loadF64($l4 + 280));
$l7 = (namespace\__loadI64($l4 + 432));
$l8 = (namespace\__loadI64($l4 + 424));
$l9 = (namespace\__loadI64($l4 + 472));
$l1 = (namespace\__loadI328U($l4 + 296));
F1003::run(($l4 + 304) & 0xFFFFFFFF);
if ((($l9 !== ((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8)))) { goto B65; }
$l7 = 0;
if (($l1 & 1)) { goto B64; }
$l10 = 0.0;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B87; }
$l10 = $l3;
if ((($l3 != (0.0)))) { goto B87; }
$l10 = 0.0;
B87:
$l7 = \unpack('q', \pack('e', $l10))[1];
$l5 = 1;
goto B64;
B66:
F1003::run(($l4 + 304) & 0xFFFFFFFF);
B65:
$l7 = 0;
B64:
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 576) & 0xFFFFFFFF;
}
}
