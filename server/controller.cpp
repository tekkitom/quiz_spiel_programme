#include "controller.h"

Controller::Controller(QObject *parent) : QObject(parent) {

    tcpServer = new QTcpServer(this);
    tcpServerListening = false;
}

/**
 * @brief gibt Netzwerk-Connect-Status des Servers zurück
 * @return listen-Status des Servers
 *
 * Der TCP-Server wird abgefragt und die Antwort von isListening wird in tcpServerListening abgespeichert.
 * Zusätzlich wird die Antwort von isListening zurückgegeben.
 */
bool Controller::tcpServerIsListening()
{
    tcpServerListening = tcpServer->isListening();
    return tcpServerListening;
}

/**
 * @brief Startet den TCP-Server
 * @param portNr Nr des TCP-Ports für den Betrieb des Servers
 *
 * Startet den Server und öffnet den Port (TCP). Nimmt Verbindungen von Clients an.
 */
void Controller::startTcpServer(ushort portNr)
{
    if(!tcpServer->isListening()){
        tcpServer->listen(QHostAddress::Any, portNr);
        connect(tcpServer, &QTcpServer::newConnection, this, &Controller::newConnection);
    }

    tcpServerListening = tcpServer->isListening();
}

/**
 * @brief Schließt Port, keine neuen Connects
 *
 * Schließt den Port des Servers und nimmt keine neuen Connects mehr an.
 * Bestehende Verbindungen bleiben offen.
 */
void Controller::closeTcpServer()
{
    if(tcpServer->isListening())
        tcpServer->close();

    tcpServerListening = tcpServer->isListening();
}

void Controller::newConnection()
{
    QTcpSocket* tempSocket = nullptr;




}