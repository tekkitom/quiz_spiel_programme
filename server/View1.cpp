#include "View1.h"
#include "ui_View1.h"

View1::View1(QWidget *parent)
    : QWidget(parent)
    , ui(new Ui::View1)
{
    ui->setupUi(this);

    myController = make_unique<Controller>(this);
    myModelData = make_unique<ModelData>(this);

    connect(ui->btnStart, &QPushButton::clicked, this, &View1::startStopNetServer);
    connect(ui->btnClearLog, &QPushButton::clicked, this, &View1::clearLog);
    connect(ui->btnEditClient, &QPushButton::clicked, this, &View1::editNetClient);
    connect(ui->btnDisconnectClient, &QPushButton::clicked, this, &View1::disconnectNetClient);
}

View1::~View1()
{
    delete ui;
}

/**
 * @brief Aufruf: Start/Stop vom Server + Status
 *
 * Startet bzw. stoppt den TCP-Server. Zeigt den Status (Port ist offen / geschlossen) im Widget an.
 */
void View1::startStopNetServer()
{
    bool tcpServerIsListening = false;
    ushort portNr = 0;

    tcpServerIsListening = myController->tcpServerIsListening();

    if(!tcpServerIsListening)
    {
        portNr = ui->edtPort->value();
        myController->startTcpServer(portNr);
    }
    else
        myController->closeTcpServer();

    tcpServerIsListening = myController->tcpServerIsListening();

    if(tcpServerIsListening)
        ui->labTcpServerIsListening->setText("is listening");
    else
        ui->labTcpServerIsListening->setText("is sleeping");
}

/**
 * @brief Löscht Log-Fenster
 */
void View1::clearLog()
{

}

/**
 * @brief Einstellmöglichkeiten für Client
 *
 * Inhalt noch offen. Wahscheinlich Name, Grunddaten, ggf. Einzeldaten (Punkte, Passwort, ...)
 */
void View1::editNetClient()
{

}

/**
 * @brief Trennt einzelne Verbindung
 *
 * Trennt eine einzelne Verbindung eines Clients.
 */
void View1::disconnectNetClient()
{

}
