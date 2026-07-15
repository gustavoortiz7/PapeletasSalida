<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= yii\helpers\Html::encode($this->title) ?></title>
    <style>
        body {
            background:rgb(61, 131, 202);
            margin: 20px;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .qr-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qr-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.10);
            max-width: 600px;
            width: 100%;
            margin: 32px;
            padding: 0;
        }
        .qr-card-body {
            padding: 32px 24px 24px 24px;
        }
        .qr-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 24px;
            color: #222;
        }
        .qr-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        .qr-table th, .qr-table td {
            border: 1px solidrgb(4, 15, 26);
            padding: 10px 14px;
            text-align: left;
            font-size: 1rem;
        }
        .qr-table th {
            background: #f1f3f5;
            font-weight: 500;
            color: #333;
            width: 40%;
        }
        .qr-table tr:nth-child(even) td {
            background: #f8f9fa;
        }
        .qr-table tr:hover td {
            background: #e9ecef;
        }
        @media (max-width: 700px) {
            .qr-card { max-width: 98vw; margin: 8px; }
            .qr-card-body { padding: 16px 4px; }
            .qr-title { font-size: 1.1rem; }
        }
    </style>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
    <div class="qr-container">
        <div class="qr-card">
            <div class="qr-card-body">
                <?= $content ?>
            </div>
        </div>
    </div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
