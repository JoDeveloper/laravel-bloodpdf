<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F142 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = (namespace\f252(($l1 + 1688) & 0xFFFFFFFF, $l2));
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B7; }
$l4 = $l5;
if ((($l5 != (0.0)))) { goto B7; }
$l4 = 0.0;
B7:
$l5 = (namespace\f252(($l1 + 1712) & 0xFFFFFFFF, $l2));
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B17; }
$l3 = $l5;
if ((($l5 != (0.0)))) { goto B17; }
$l3 = 0.0;
B17:
$l5 = 0.0;
$l6 = 0.0;
$l7 = (namespace\f252(($l1 + 1736) & 0xFFFFFFFF, $l2));
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B29; }
$l6 = $l7;
if ((($l7 != (0.0)))) { goto B29; }
$l6 = 0.0;
B29:
$l2 = (namespace\f252(($l1 + 1760) & 0xFFFFFFFF, $l2));
if (((((int)(($l2 >= (0.0)))) === 0))) { goto B39; }
$l5 = $l2;
if ((($l2 != (0.0)))) { goto B39; }
$l5 = 0.0;
B39:
$l2 = (F619::run($l6));
$l3 = (F619::run($l3));
$l4 = (F619::run($l4));
namespace\__storeF64($l0 + 24, (F619::run($l5)));
namespace\__storeF64($l0 + 16, $l2);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l4);
}
}
