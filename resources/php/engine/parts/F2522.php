<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2522 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l3 * (0.5);
$l7 = $l4 * (0.5);
if ((($l6 < $l7))) { goto B9; }
if ((($l7 != $l7))) { goto B9; }
if ((($l6 == $l7))) { goto B16; }
$l6 = $l7;
goto B9;
B16:
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
B9:
namespace\__storeF64($l5 + 408, $l2);
namespace\__storeI328($l5 + 392, 0);
$l8 = $l1 + $l6;
namespace\__storeF64($l5 + 400, $l8);
F1398::run($l0, ($l5 + 392) & 0xFFFFFFFF);
namespace\__storeF64($l5 + 352, $l2);
$l3 = $l1 + $l3;
$l9 = $l3 - $l6;
namespace\__storeF64($l5 + 344, $l9);
namespace\__storeI328($l5 + 336, 1);
F1398::run($l0, ($l5 + 336) & 0xFFFFFFFF);
namespace\__storeF64($l5 + 320, $l3);
namespace\__storeF64($l5 + 304, $l3);
namespace\__storeF64($l5 + 296, $l2);
$l10 = $l6 * (0.55228475);
$l11 = $l9 + $l10;
namespace\__storeF64($l5 + 288, $l11);
namespace\__storeI328($l5 + 280, 2);
$l7 = $l2 + $l6;
namespace\__storeF64($l5 + 328, $l7);
$l12 = $l7 - $l10;
namespace\__storeF64($l5 + 312, $l12);
F1398::run($l0, ($l5 + 280) & 0xFFFFFFFF);
$l7 = $l2 + $l4;
namespace\__storeF64($l5 + 272, $l7);
namespace\__storeF64($l5 + 264, $l9);
namespace\__storeF64($l5 + 256, $l7);
namespace\__storeF64($l5 + 248, $l11);
$l6 = $l7 - $l6;
$l4 = $l6 + $l10;
namespace\__storeF64($l5 + 240, $l4);
namespace\__storeF64($l5 + 232, $l3);
namespace\__storeI328($l5 + 224, 2);
F1398::run($l0, ($l5 + 224) & 0xFFFFFFFF);
namespace\__storeF64($l5 + 184, $l7);
namespace\__storeF64($l5 + 176, $l8);
namespace\__storeI328($l5 + 168, 1);
F1398::run($l0, ($l5 + 168) & 0xFFFFFFFF);
namespace\__storeF64($l5 + 160, $l6);
namespace\__storeF64($l5 + 152, $l1);
namespace\__storeF64($l5 + 144, $l4);
namespace\__storeF64($l5 + 136, $l1);
namespace\__storeF64($l5 + 128, $l7);
$l6 = $l8 - $l10;
namespace\__storeF64($l5 + 120, $l6);
namespace\__storeI328($l5 + 112, 2);
F1398::run($l0, ($l5 + 112) & 0xFFFFFFFF);
namespace\__storeF64($l5 + 104, $l2);
namespace\__storeF64($l5 + 96, $l8);
namespace\__storeF64($l5 + 88, $l2);
namespace\__storeF64($l5 + 80, $l6);
namespace\__storeF64($l5 + 72, $l12);
namespace\__storeF64($l5 + 64, $l1);
namespace\__storeI328($l5 + 56, 2);
F1398::run($l0, ($l5 + 56) & 0xFFFFFFFF);
namespace\__storeI328($l5, 3);
F1398::run($l0, $l5);
$__bloodpdfEngineG0 = ($l5 + 448) & 0xFFFFFFFF;
}
}
